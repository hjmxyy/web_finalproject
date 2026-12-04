# 笔记对照速查

- 主笔记：`D:\downloads\Technology for Web Development.pdf`（92 页）
- 补充笔记：`Technology for Web Development (1).pdf` 只有一句：
  “Create a login php in the util (tools) folder” → 已做 `util/login.php`

## 常用片段位置

| 需要什么 | 笔记页 | 本项目文件 |
|---|---|---|
| Bootstrap 页面骨架 + navbar | p14 | `includes/header.php` |
| 导航链接 / 下拉 / 搜索框 | p15 | `includes/header.php` |
| container / row / col / card / nav-tabs | p16 | `index.php`、`items.php`、`item.php` |
| form-label / form-control / 表单按钮 | p60–66 | `login.php`、`register.php`、`forgot-password.php`、`contact.php` |
| session_start / $_SESSION / 登出 | p85、p88、p89 | `includes/auth.php`、`logout.php` |
| simplexml_load_file / foreach / asXML | p90 | `includes/xml.php`、`data/*.xml` |

## 交作业时怎么讲

1. 站点用 Bootstrap 5.3 CDN，所有组件 class 都来自笔记。
2. 数据不用数据库，用 `data/` 里的 XML + SimpleXML。
3. 登录用 `$_SESSION`；`util/login.php` 按补充笔记单独放在 util 文件夹。
4. `CODE-NOTES-MAPPING.md` 是逐页对照表，`SUBMISSION-CHECKLIST.md` 是提交清单。
