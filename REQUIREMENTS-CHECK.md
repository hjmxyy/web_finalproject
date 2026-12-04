# 对照 Final Project Part II 要求（自查）

| 要求 | 当前状态 | 还要做什么 |
|---|---|---|
| Register：前后端校验 + 写 XML | 部分 | 邮箱必须 @gmail.com、密码 8 位以上且含大小写+数字、两次一致、去空格、邮箱不能重复；补 JS 即时提示 |
| Login：XML 校验 + session + 错误提示 | 完成 | 检查错误文案 |
| Forgot Password：发验证码到 Gmail，输入验证码后才能改密码 | **未完成** | 验证码生成/发信/校验/重置密码页 |
| Item 列表：XML 读取 + 关键词或分类筛选 | 完成 | 可补分类筛选 |
| Item 详情：按参数取单条 | 完成 | — |
| Home：XML 显示内容（featured/latest） | 部分 | 加 “Latest entries”（从 items.xml 取 6 条） |
| Contact：提交写入 XML + 成功提示 | 部分 | 目前只校验，未落盘；加 data/contact-messages.xml |
| FAQ：XML 或统一数据文件 | 完成 | — |
| 数据存 XML、data/ 统一、不用 MySQL | 完成 | 检查所有 XML 结构一致 |
| 邮件真实发送到 Gmail | **未完成** | 需选发送方式 |
| Bootstrap 复用 Part I、响应式 | 完成 | — |
| 禁用第三方框架/外部 PHP/JS 库 | 基本符合 | 只用 Bootstrap CDN + 自写 PHP/SMTP |
| 安全：密码哈希、session、输入过滤 | 部分 | 全站输出统一 wk_escape；CSRF 已有 |
| 共享代码放 includes/ | 完成 | — |
| 目录结构 img/css/js/data/includes/*.php | 基本符合 | 缺 group_contribution_form.pdf |
| 文件头注释（组号、学号姓名、日期、作业名） | 部分 | CSS/JS/XML 也要加；函数注释补“作用/输入/输出” |
| 单个 public GitHub 仓库、代码+贡献表 | 部分 | index.php 还没上传；提交历史要两周、分阶段、每人自己账号 |
| 20 分钟演示 + 10 分钟 FAQ、现场 XAMPP 跑注册/登录/找回 | 未完成 | 需要 slides、演示脚本、贡献表 |

## 需要你确认的三件事

1. **找回密码的邮件怎么发？**
   - 方案 A（推荐）：Gmail SMTP，用 App Password；我在 `includes/mailer.php` 里自己写 socket 发信（不用第三方库），账号密码放 `includes/mail-config.php` 并加进 `.gitignore`
   - 方案 B：PHP `mail()`（学校电脑通常没配邮件服务器，容易发不出去）
2. **GitHub 怎么提交？** 要求每个成员用自己的账号、commit 分两周。我这边可以按功能拆成多次 commit，但 push 需要你的账号/令牌；先说清楚谁推、推到 `main` 还是 `home-page` 分支。
3. **贡献表百分比**：三个人分别负责哪些页面/功能？我按这个生成 `group_contribution_form.pdf` 草稿。

## 我可以马上开始（不等回复）

- Register 的 Gmail/复杂度/重复校验（前端 JS + 后端 PHP）
- Contact 写入 `data/contact-messages.xml` 并显示成功提示
- Home 增加 “Latest entries” 区块
- 所有文件补组号/学号/日期/作业名头注释
- 写找回密码的验证码表结构与页面骨架（发信部分等方案确定）

> AI 使用政策提醒：允许用它查资料、调错、给思路，但**不能原样粘贴生成内容**；代码要能自己讲清楚。建议你逐页过一遍，我可以给每页的讲解稿。
