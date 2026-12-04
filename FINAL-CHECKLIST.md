# 交付前 30 分钟清单

## 必做（不做会明显扣分）

1. **配 Gmail App Password** → 复制 `includes/mail-config.sample.php` 为
   `includes/mail-config.php`，填 `william.huaaang@gmail.com` + 16 位 App Password，
   实测找回密码收到验证码邮件。
2. **删冗余文件**（结构分）：
   - `contactyoyo.php`、`contact-yoyo.php`、`contact-yoyo.css`
   - `item_detail.php`、`includes/entry.php`、`appearance.css`
   - `data/item_details.xml`
   - `includes/Login-Page.html`（login.php 已是正式页）
3. **补头部注释**：`includes/appearance-panel.php`、`includes/mail-config.sample.php`
   缺组号/学号/姓名/日期/作业名。
4. **贡献表 PDF**：写明三人负责页面与百分比，与 GitHub 提交记录对应。
5. **分账号提交**：至少每页一个 commit，三名成员各自账号推（不能一个人全提交）。

## 演示前 10 分钟

- 确认 XAMPP 的 Apache 已启动、`htdocs` 下项目可写 `data/users.xml`。
- 打开 `http://localhost/<项目>/`，依次演示：注册（Gmail + 弱密码被拒）→ 登录 →
  找回密码收邮件 → 条目搜索 → 条目详情 → 留言写入 XML → FAQ。
- 准备 `demo / demo1234` 备用账号。

## 提交材料

- [ ] 代码已在 public 仓库
- [ ] group_contribution_form.pdf 在仓库根目录
- [ ] slides（含 XML 结构、校验规则、找回密码流程、分工）
- [ ] 截图/录屏备份（现场网络不稳时用）
