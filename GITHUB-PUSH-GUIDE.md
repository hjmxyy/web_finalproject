# 上传首页到 GitHub（待推送）

## 已完成的本地提交

- 仓库：`D:\document\web_finalproject-work`
- 分支：`main`
- commit：`6d89047` — “Add home page and its XML data (main page, languages, sister projects)”
- 包含文件（4 个，576 行新增）：

```
index.php
data/main-page.xml
data/languages.xml
data/sister-projects.xml
```

## 为什么还没到 GitHub

1. 这台机器访问不了 github.com（`curl` 返回 000，`git push` 报
   `Recv failure: Connection was reset`），不是仓库或权限问题。
2. 本地也没有配置 GitHub 账号凭据，无法代替你登录。

## 你在自己电脑上推

```bat
cd /d D:\document\web_finalproject-work
git push origin main
```

弹出登录时用 `hjmxyy` 账号 + Personal Access Token（不是密码）。

### 想用你自己的提交身份

```bat
git commit --amend --author="SHI Hau Yan <你的GitHub邮箱>" --no-edit
git push origin main
```

## 备用

已生成仓库包：`D:\document\web_finalproject-home.bundle`
换一台机器时可以：

```bat
git clone web_finalproject-home.bundle web_finalproject-work
```

## 注意

- 这次只提交了首页和它的三份 XML；登录、注册、联系、FAQ 等改动还在工作区未提交。
- 按要求，后续建议按页面/功能拆成多次 commit，并由各成员用自己的账号提交。
