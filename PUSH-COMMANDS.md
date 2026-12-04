# 推送命令：CMD / PowerShell 区别

## 方案 A（推成新分支 home-page）

### CMD
```bat
cd /d D:\document\web_finalproject-work
git push origin HEAD:refs/heads/home-page
```

### PowerShell
```powershell
cd D:\document\web_finalproject-work
git push origin HEAD:refs/heads/home-page
```

> `/d` 是 CMD 切盘符的参数；PowerShell 里 `cd D:\...` 会自动切盘，不需要 `/d`。

## 方案 B（并进 main）

### PowerShell
```powershell
cd D:\document\web_finalproject-work
git stash
git pull --rebase origin main
git push origin main
git stash pop
```

## 登录

弹窗要求登录时：
- 用户名：`hjmxyy`
- 密码：Personal Access Token（不是 GitHub 登录密码）
