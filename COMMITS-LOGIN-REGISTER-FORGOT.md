# 已拆好的三个 commit

| commit | 说明 | 文件 |
|---|---|---|
| `236e75f` | Add login, logout and session helpers | `.gitignore`、`data/users.xml`、`includes/auth.php`、`login.php`、`logout.php`、`util/login.php` |
| `5673842` | Add registration page with Gmail and password validation | `register.php` |
| `ca7d7b3` | Add forgot-password flow with email verification code | `forgot-password.php`、`includes/mailer.php`、`includes/mail-config.sample.php`、`data/password-resets.xml` |

只包含相关文件，其它页面和样式仍未提交。

## 推送（还是推到 home-page 分支）

```bat
cd /d D:\document\web_finalproject-work
git push origin HEAD:refs/heads/home-page
```

推送后 `home-page` 分支会比现在多 3 个 commit，PR 里能看到分阶段记录。
