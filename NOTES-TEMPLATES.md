# 笔记模板对照（页码 → 本项目）

| 笔记页 | 内容 | 本项目的用法 |
|---|---|---|
| p14 | Bootstrap 页面骨架 + navbar | `includes/header.php`：`navbar navbar-expand-lg bg-body-tertiary`、`container`、`navbar-brand`、`navbar-nav`、`navbar-toggler` |
| p15 | 导航链接 / 搜索框 | 同一文件的 `navbar-nav`、`d-flex` + `form-control` 搜索 |
| p16 | container / row / col / card / nav-tabs | `index.php`、`items.php`、`item.php` 的栅格与卡片 |
| p60–64 | form-control / 搜索栏 | 站头搜索、`items.php` 搜索框 |
| p65–66 | 表单 + form-label | `login.php`、`register.php`、`forgot-password.php`、`contact.php` |
| p60–66 | Contact us 的留言表单 | `contact.php`：`card` + `form-label` + `form-control` + `btn btn-primary` |
| p85 | session_start + POST | `includes/auth.php`、`login.php` |
| p88 | 读取 $_SESSION 显示状态 | `includes/header.php` 的 Hi 用户名 |
| p89 | POST 后 header('Location') | `login.php`、`util/login.php`、`logout.php` |
| p90 | simplexml_load_file / foreach / asXML | `includes/xml.php`、`data/*.xml` |
| (1).pdf | Create a login php in the util (tools) folder | `util/login.php` |
