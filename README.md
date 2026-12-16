# UMHS WordPress 网站（中英双语）

## 文件说明

| 文件 | 说明 |
|---|---|
| `umhs/` → `umhs-theme.zip` | 网站主题：页面版式和样式 |
| `umhs-core/` → `umhs-core.zip` | 核心插件：案例、设备、应用领域、服务这些内容类型，询价表单，以及一键初始化 |
| `tools/build_blueprint.py` | 生成 WordPress Playground 预览链接 |

把内容类型放在插件里，是为了以后换主题时内容不会丢。

## 语言
- 用 **Polylang**（免费插件）管理中英文。
- 英文是默认语言，网址不带前缀，例如 `/services/`；中文在 `/zh/` 下，例如 `/zh/gongcheng-fuwu/`。
- 每篇内容都有中英两个版本，在后台列表里用国旗图标切换。

## 后台怎么改内容
| 要改的东西 | 后台位置 |
|---|---|
| 工程案例 | **Projects**：正文、摘要（卡片上的简介）、特色图片、详细信息（船型、系统、工作范围、交付内容）|
| 设备与零件 | **Equipment & Parts** |
| 应用领域 | **Applications** |
| 工程服务 | **Services** |
| 页面标题、页首简介、页首大图 | **Pages**：标题、摘要、特色图片。首页的特色图片就是首屏大图 |
| 首页各区标题、服务流程、技术能力、表单文字 | **Languages → Translations**（分组 “UMHS”），可以分别编辑中文和英文 |
| 电话、邮箱、询价接收邮箱 | **Appearance → Customize → UMHS contact** |
| 收到的询价 | **Inquiries**：每条询价的详情和附件都在这里 |
| 显示顺序 | 编辑页右侧 **Page Attributes → Order**，数字小的排在前面 |

## 部署到正式主机
1. 安装 WordPress，在 **Settings → Permalinks** 选择 “Post name”。
2. 在 **Plugins → Add New** 安装并启用 **Polylang**。
3. 上传并启用 `umhs-core.zip`（插件）和 `umhs-theme.zip`（主题）。
4. 打开 **Tools → UMHS setup**，点击 “Run setup”，会创建语言、页面和示例内容。只在新站点运行一次。
5. 安装 SMTP 插件（例如 WP Mail SMTP），否则询价邮件发不出去；询价记录始终会保存在后台。
6. 建议再安装：备份插件 UpdraftPlus、SEO 插件 Rank Math 或 Yoast（都兼容 Polylang），并开启主机提供的 HTTPS。
7. 在媒体库把占位插图换成真实照片。

## 安全说明
- 询价附件只接受 JPG、PNG、PDF、DWG、DXF，单个文件不超过 10 MB，每次最多 5 个。
- 附件会存到 `uploads/umhs-inquiries/`，文件名前面加了随机字符串，别人猜不到网址。如果主机允许，建议再禁止这个目录被直接浏览。
- 表单有防重复提交校验（nonce）和防机器人的隐藏字段（honeypot）。如果垃圾询价多，可以再加 reCAPTCHA 或 Cloudflare Turnstile。

## 打包与预览

```bash
# 打包成可上传到 WordPress 后台的 zip
zip -r umhs-theme.zip umhs
zip -r umhs-core.zip umhs-core

# 生成 Playground 预览链接（不需要主机，浏览器里直接运行，带示例内容并自动登录后台）
python3 tools/build_blueprint.py
# 链接写在 dist/playground-url.txt，配置写在 dist/blueprint.json
```

改完主题或插件后重新运行这条命令，就能得到新的预览链接。
