# README 更新说明（2026-12-04）

本次按笔记把实现重做了一遍，主要变化：

1. **导航栏**：`includes/header.php` 改成笔记 p14 的标准写法
   `navbar navbar-expand-lg bg-body-tertiary` + `container` + `navbar-brand` +
   `navbar-nav` + `navbar-toggler` + `d-flex` 搜索表单。
2. **页面骨架**：首页、条目页都用 `container` / `row` / `col-*` / `card`（p16）。
3. **表单**：登录、注册、忘记密码、留言统一 `card` + `form-label` /
   `form-control` / `btn btn-primary`（p60–66）。
4. **登录状态**：按 p85、p88、p89 使用 `session_start()`、`$_SESSION`、
   POST 后 `header('Location: ...')`，代码在 `includes/auth.php`。
5. **数据**：全部用 `simplexml_load_file()` + `foreach`（p90），文件在 `data/`。
6. **util/login.php**：按补充笔记 “Create a login php in the util (tools) folder”
   单独放在 `util/` 文件夹。
7. 新增 `CODE-NOTES-MAPPING.md`、`NOTES-CHEATSHEET.md`、`SUBMISSION-CHECKLIST.md`。

GitHub 仓库只读取，未上传、未删除任何内容。
