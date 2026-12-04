# 找回密码报错排查记录

## 现象

1. 提交邮箱后页面顶部出现 “The form expired. Please try again.”
2. 输入验证码、改密码那一步出现 Fatal error: Call to undefined function wk_valid_password()
3. 注册成功却不跳转，刷新后像是什么都没发生

## 原因与修复

### 1. form expired（CSRF）

`forgot-password.php` 在 include `header.php` 之前就调用了 `wk_csrf_ok()`，
那时 `session_start()` 还没执行，`$_SESSION` 是空的，token 必然对不上。

修复：在 `wk_csrf_ok()` 开头补

```php
if (!wk_session_active() && !headers_sent()) {
    wk_auth_start();
}
```

位置：`includes/auth.php` → `wk_csrf_ok()`。

### 2. wk_valid_password() 未定义

`wk_register_user()` 里引用了 `wk_valid_gmail()` 和 `wk_valid_password()`，
但这两个函数没有写进 `auth.php`。

修复：在 `includes/auth.php` 增加

- `wk_valid_gmail()`：必须是 `@gmail.com`
- `wk_valid_password()`：≥8 位且含大写、小写、数字

### 3. 注册后不跳转

`register.php` 先 `require header.php`（已经输出 HTML），然后才处理 POST，
`header('Location: index.php')` 自然失败。

修复：把 POST 处理移到 `require header.php` 之前。

## 验证（可写副本 127.0.0.1:8100）

- 发送验证码 → 200，验证码写入 `storage/mail-outbox.log`
- 输入验证码 → “Code accepted”
- 改密码 → “Password changed. You can log in now.”，users.xml 的 hash 已更新
- 新密码登录 → 302 到首页
- 注册 `xxx@gmail.com` → 302；注册 `xxx@example.org` → 提示必须 Gmail

## 邮件还是没真发？

`includes/mail-config.php` 还不存在，所以现在走演示模式：验证码写进
`storage/mail-outbox.log`，页面提示 “SMTP is not configured”。

要真发：

1. 把 `includes/mail-config.sample.php` 复制成 `includes/mail-config.php`
2. 填入 Gmail 地址和 **App Password**（16 位，不是登录密码）
3. `includes/mail-config.php` 已在 `.gitignore` 里，不会进 GitHub
4. 重新试一次，收件箱应收到 “Wiktionary password reset code”
