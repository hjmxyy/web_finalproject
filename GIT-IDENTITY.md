# Git 身份（已生效）

```ini
[user]
    name  = Huang Kin Ming
    email = william.huaaang@gmail.com
```

- 仓库：`D:\document\web_finalproject-work`
- 首页 commit：`f5df46f`
  - 作者：Huang Kin Ming `<william.huaaang@gmail.com>`
  - 内容：`index.php` + `data/main-page.xml` + `data/languages.xml` + `data/sister-projects.xml`

## 推送

```bat
cd /d D:\document\web_finalproject-work
git push origin main
```

## 邮件发信（可选）

找回密码可以用 `william.huaaang@gmail.com` 发信，但还需要 **Gmail 应用专用密码**：

1. 复制 `includes/mail-config.sample.php` 为 `includes/mail-config.php`
2. 填：
   - `username` / `from`：`william.huaaang@gmail.com`
   - `app_password`：16 位应用专用密码
3. 文件已在 `.gitignore`，不会上传
