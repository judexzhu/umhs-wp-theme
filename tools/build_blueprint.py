"""Bundle the theme + plugin into a self-contained Playground Blueprint and a shareable link."""
import json, os, sys, base64

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
TEXT = (".php", ".css", ".js", ".json", ".svg", ".txt", ".md")

def tree(path):
    out = {}
    for name in sorted(os.listdir(path)):
        p = os.path.join(path, name)
        if name.startswith(".") or name in ("node_modules", "tests", "tools"):
            continue
        if os.path.isdir(p):
            sub = tree(p)
            if sub:
                out[name] = sub
        elif name.endswith(TEXT):
            out[name] = open(p, encoding="utf-8").read()
    return out

def blueprint(polylang_dir=None, wp="latest"):
    pll = ({"resource": "literal:directory", "name": "polylang", "files": tree(polylang_dir)} if polylang_dir
           else {"resource": "wordpress.org/plugins", "slug": "polylang"})
    return {
        "$schema": "https://playground.wordpress.net/blueprint-schema.json",
        "meta": {"title": "UMHS website preview", "author": "UMHS"},
        "landingPage": "/",
        "preferredVersions": {"php": "8.3", "wp": wp},
        "features": {"networking": True},
        "login": True,
        "steps": [
            {"step": "setSiteOptions", "options": {"permalink_structure": "/%postname%/", "blogname": "UMHS"}},
            {"step": "installPlugin", "pluginData": pll},
            {"step": "installPlugin", "pluginData": {"resource": "literal:directory", "name": "umhs-core", "files": tree(f"{ROOT}/umhs-core")}},
            {"step": "installTheme", "themeData": {"resource": "literal:directory", "name": "umhs", "files": tree(f"{ROOT}/umhs")}, "options": {"activate": True}},
            {"step": "runPHP", "code": "<?php define( 'WP_ADMIN', true ); require_once '/wordpress/wp-load.php'; umhs_core_install_demo();"},
        ],
    }

if __name__ == "__main__":
    os.makedirs(f"{ROOT}/dist", exist_ok=True)
    bp = blueprint()
    s = json.dumps(bp, ensure_ascii=True, separators=(",", ":"))  # ASCII-only so the Base64 link is safe
    open(f"{ROOT}/dist/blueprint.json", "w").write(json.dumps(bp, ensure_ascii=False, indent=1))
    url = "https://playground.wordpress.net/#" + base64.b64encode(s.encode()).decode()
    open(f"{ROOT}/dist/playground-url.txt", "w").write(url)
    if len(sys.argv) > 1:  # local test variant with a local Polylang copy
        t = blueprint(sys.argv[1], sys.argv[2] if len(sys.argv) > 2 else "latest")
        open(f"{ROOT}/dist/blueprint-test.json", "w").write(json.dumps(t, ensure_ascii=False))
    print("blueprint bytes", len(s), "url chars", len(url))
