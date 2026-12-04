# 交作业前检查清单

## 文件

- [x] `index.php` —— 首页，三份 XML 驱动
- [x] `items.php` —— 条目列表 + 搜索 + A–Z
- [x] `item.php` —— 条目详情，404 处理
- [x] `faq.php` —— Help:FAQ，手风琴
- [x] `contact.php` —— Contact us + 留言表单
- [x] `login.php` / `util/login.php` —— 登录
- [x] `register.php` —— 注册，写 `data/users.xml`
- [x] `forgot-password.php` —— 找回密码提示
- [x] `logout.php` —— 退出
- [x] `appearance.php` —— 字号 / 宽度 / 主题
- [x] `includes/header.php`、`footer.php`、`auth.php`、`xml.php`、`helpers.php`
- [x] `data/*.xml`

## 笔记对照

见 `CODE-NOTES-MAPPING.md`：navbar p14、grid/card p16、form p60–66、session p85–89、simplexml p90、(1).pdf → `util/login.php`。

## 本地运行

1. 把 `web_finalproject-work` 放进 `C:\xampp\htdocs\`（例如命名为 `wiktionary`）。
2. 启动 Apache，访问 `http://localhost/wiktionary/`。
3. 演示账号：`demo / demo1234`、`alice / group4pass`。

> 直接双击 `.php` 文件不行，必须通过 Apache/PHP 运行。

## 已知限制

- 注册需要 `data/users.xml` 可写；被沙箱限制时页面会提示 “not writable”，放到 XAMPP 的 htdocs 下即可。
- 找回密码只做提示，不发送真实邮件（课堂项目没有邮件服务）。
- GitHub 仓库只读，所有改动都在本地副本。
