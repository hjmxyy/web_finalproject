# 代码与笔记对照表（Technology for Web Development）

更新日期：2026-12-04

这份表格说明每一页用的是笔记里的哪一段模板，方便交作业时对照检查。

| 页面 / 文件 | 用的模板 | 笔记页 | 说明 |
|---|---|---|---|
| `includes/header.php` | Bootstrap navbar | p14 | `navbar navbar-expand-lg bg-body-tertiary`、`container`、`navbar-brand`、`navbar-nav`、`navbar-toggler`、`d-flex` 搜索表单 |
| `index.php` | Grid + Card | p16 | `container` / `row` / `col-lg-7`、`col-lg-5`、`col-lg-6`、`row-cols-lg-3`，词卡用 `card` |
| `login.php`、`util/login.php` | Form + Card | p60–66 | `card`、`form-label`、`form-control`、`btn btn-primary`；POST 后 `header('Location')` |
| `register.php`、`forgot-password.php` | Form + Card | p60–66 | 同上，加上服务端校验 |
| `contact.php` | Form + Card | p60–66 | 表单部分与登录页一致 |
| `items.php` | Grid + Card | p16 | `row` / `col-*`、`card`、`badge` |
| `item.php` | Grid | p16 | 正文 `col-lg-9` + 目录 `col-lg-3` |
| `faq.php` | Accordion + List group | p16–17 | `accordion`、`accordion-item`、`accordion-button` |
| `includes/auth.php`、`login.php`、`logout.php` | Session | p85、p88、p89 | `session_start()`、`$_SESSION`、`header('Location: ...')`、`unset()` |
| `includes/xml.php`、`items.php`、`item.php`、`faq.php` | SimpleXML | p90 | `simplexml_load_file()`、`foreach`、`asXML()` |
| `util/login.php` | util 文件夹登录页 | (1).pdf | 那一页只有一句要求，本文件就是按它建的 |

## 说明

- 所有页面都通过 `https://cdn.jsdelivr.net/npm/bootstrap@5.3.3` 引入 Bootstrap，组件只用笔记里出现过的 class。
- 自定义 CSS 只补充颜色、宽度和参考站版式，不改 Bootstrap 组件本身的行为。
- 数据一律放在 `data/` 下的 XML，用 SimpleXML 读，不接数据库（符合作业要求）。
- GitHub 仓库只读取、未做任何提交或删除。
