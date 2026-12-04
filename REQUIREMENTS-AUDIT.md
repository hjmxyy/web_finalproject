# 是否符合作业要求（自查结论）

## 已经符合

| 要求 | 现状 |
|---|---|
| 8 个页面动态化 | Home / Items / Item Detail / FAQ / Contact / Register / Login / Forgot 全部有 |
| XML 存数据、不用 MySQL | 全部 `data/*.xml` + SimpleXML；无 mysqli/PDO |
| Item 列表从 XML + 关键词 | `items.php` 搜索 + A–Z 过滤 |
| Item 详情按参数 | `item.php?id=`，404 处理 |
| Home 显示 XML 内容 | WOTD、语言、姐妹项目、Latest entries 全部读 XML |
| Contact 提交写 XML + 成功提示 | 写 `data/contact-messages.xml` |
| FAQ 从 XML | `data/faq.xml`，20 节手风琴 |
| 注册前后端校验 | JS 即时提示 + PHP：Gmail、≥8 位大小写数字、两次一致、邮箱不重复、用户名规则 |
| 登录 XML 校验 + session | `users.xml` + `password_verify` + `$_SESSION` |
| 密码哈希、session、输出转义 | 已用 `password_hash`、`wk_auth_start`、`wk_escape` |
| Bootstrap 复用 Part I | 5.3.3 CDN + navbar/card/form/accordion/grid |
| includes 共享代码 | auth / mailer / xml / helpers / header / footer |
| 文件头注释 | 主要 PHP、CSS 都有组号、学号、姓名、日期、作业名 |

## 还差 / 有风险

1. **找回密码没真发邮件**：`includes/mail-config.php` 不存在，现在只写
   `storage/mail-outbox.log`。要求明确“必须真的发到 Gmail”，这一项不配好会扣
   动态功能分（10%）。
2. **Git 提交历史**：目前只有 4 个 commit、集中在今天，且 `main` 还没合并；
   要求“两周、分阶段、每人用自己账号提交”。
3. **缺贡献表 PDF、slides、演示脚本**：占总分 50% 的展示部分完全没准备。
4. **注释不齐**：`contact-yoyo.php`、`contactyoyo.php`、
   `includes/appearance-panel.php`、`includes/mail-config.sample.php`
   没有组号/学号头；HTML 文件（`includes/Login-Page.html`）也没有。
5. **结构里还有冗余文件**：`contactyoyo.php`、`contact-yoyo.php`、
   `contact-yoyo.css`、`item_detail.php`、`includes/entry.php`、
   `appearance.css`、`data/item_details.xml`（旧版双轨）。
   评分里的“代码结构/规范”可能因此扣分。
6. **沙箱限制**：注册/联系写 XML 在 D:\document 下会被拒，
   需要 XAMPP（htdocs）验证；我已用可写副本验证通过。

## 建议顺序

1. 删冗余文件、补头注释（半小时）
2. 配 Gmail App Password，实测找回密码收信
3. 生成贡献表 PDF + slides 大纲
4. 按页面拆 commit，三人各自账号推送（这一步只能你们做）
