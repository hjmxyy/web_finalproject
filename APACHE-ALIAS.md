# 为什么截图里没有导航条

`http://localhost/wiktionary/` 这个 Alias 指向的是仓库原版目录（只读副本），
那一版首页顶部只有 Main Page / Discussion 页签，没有我们后来加的导航条。

新版在：

- `D:\document\web_finalproject-work\index.php`
- 本地服务器：`http://127.0.0.1:8097/index.php`

## 想统一的话

XAMPP 的 `httpd.conf` 里找到：

```apache
Alias /wiktionary "D:/document/???"
```

把路径改成：

```apache
Alias /wiktionary "D:/document/web_finalproject-work"
```

保存后重启 Apache，`localhost/wiktionary/` 就会显示新版。
