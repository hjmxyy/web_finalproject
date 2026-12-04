# 要求核对 + 笔记/Bootstrap 对照（2026-12-04）

## 一、逐条要求

| 要求 | 状态 | 证据 |
|---|---|---|
| 8 个动态页 | 符合 | index / items / item / faq / contact / register / login / forgot-password |
| 数据用 XML、不用 MySQL | 符合 | `data/*.xml`；全项目无 mysqli/PDO |
| SimpleXML 读取 | 符合 | `includes/xml.php`、`index.php`、`contact.php`、`forgot-password.php` |
| Home 显示 XML 内容 | 符合 | main-page.xml、languages.xml、sister-projects.xml |
| Item 列表 + 关键词筛选 | 符合 | `items.php` 读 items.xml，`?q=` 过滤 |
| Item 详情按参数 | 符合 | `item.php?id=`，不存在返回 404 |
| Contact 写 XML + 成功提示 | 符合 | POST 写 `data/contact-messages.xml` |
| FAQ 统一数据文件 | 符合 | `data/faq.xml`，手风琴渲染 |
| 注册前后端校验 | 符合 | JS：`register.php` 131 行；PHP：`includes/auth.php` 140–172 行（Gmail、8 位大小写数字、两次一致、查重） |
| 登录 XML 校验 + session | 符合 | `includes/auth.php` password_verify + `$_SESSION` |
| 密码哈希 | 符合 | `password_hash()` / `password_verify()` |
| 输出转义 | 基本符合 | items/item/faq/contact/index 均用 `wk_escape` |
| 共享代码 includes/ | 符合 | auth / xml / header / footer / mailer / appearance-panel |
| 文件头注释（组号/学号/姓名/日期/作业名） | 部分 | 主要 PHP 有；`contact-yoyo.php`、`contactyoyo.php`、`includes/appearance-panel.php`、`includes/mail-config.sample.php` 缺 |
| 真实发验证码到 Gmail | **不符合** | `includes/mail-config.php` 不存在，只写 `storage/mail-outbox.log` |
| GitHub 公开仓库 + 两周分阶段提交 | **不符合** | 只有 4 个 commit（今天），`css/style.css` 等 43 个文件未提交 |
| 贡献表 PDF / slides / 演示 | **不符合** | 未生成 |

## 二、哪里用了笔记里的内容

| 文件 | 笔记内容 | 说明 |
|---|---|---|
| `includes/header.php` | Bootstrap Navbar（p14） | `navbar navbar-expand-lg`、`navbar-brand`、`navbar-nav`、`navbar-toggler`、搜索表单 |
| `index.php` | Grid + Card（p16） | `row` / `col-lg-*` / `card` / `card-body` |
| `items.php` | Grid + Card（p16） | `row g-4`、`col-lg-4`、`card`、`badge` |
| `item.php` | Grid（p16） | `col-lg-9` 正文 + `col-lg-3` 目录 |
| `faq.php` | Accordion（p16–17） | `accordion`、`accordion-item`、`accordion-button` |
| `login.php`、`register.php`、`forgot-password.php`、`util/login.php` | Form + Card（p60–66） | `card`、`form-label`、`form-control`、`btn btn-primary` |
| `includes/auth.php`、`login.php`、`logout.php` | Session（p85–89） | `session_start()`、`$_SESSION`、`header('Location')` |
| `includes/xml.php` | SimpleXML（p90） | `simplexml_load_file()`、`foreach` |

## 三、哪里用了 Bootstrap（实际 class）

| 文件 | Bootstrap class |
|---|---|
| header.php | navbar、navbar-expand-lg、navbar-brand、navbar-nav、navbar-toggler、nav-link、container、d-flex、form-control、btn、btn-primary、alert |
| index.php | row、col-12、col-lg-4/6/7、card、card-body、form-control、btn、btn-outline-dark、g-4、mb-* |
| items.php | row、col-lg-4、col-md-6、card、card-body、badge、form-control、btn、btn-primary、g-4 |
| item.php | row、col-lg-9、col-lg-3、card、card-body |
| faq.php | row、col-lg-9、col-lg-3、accordion、accordion-item、accordion-button、accordion-body、card |
| login / register / forgot / util/login | card、card-body、form-label、form-control、btn、btn-primary、invalid-feedback、alert、col-lg-5 |
| contact.php | **仅** form-label、form-control、btn、btn-primary、alert、d-flex、align-items-center；版式是自定义 CSS |
| appearance.php | row、col-lg-6、g-4 |
| footer.php | 无（自定义 footer） |

## 四、风险与建议

1. **Contact 页 Bootstrap 使用偏少**：评分若看“复用 Bootstrap 组件”，这页只剩表单。建议把外层改成 `container-fluid` + `row` + `col-lg-3/9`，保留现有视觉。
2. **Home 的导航条被隐藏**（`$wkBare`）：若要求每页都有 Part I 的 navbar，需要恢复或说明“参考站无导航条”。
3. **找回密码**：配 `includes/mail-config.php`（Gmail App Password）后才能真发信。
4. **Git**：`css/style.css`、contact/FAQ/items 等 43 个改动仍未提交。
5. **注释**：补齐 4 个缺头注释文件。
