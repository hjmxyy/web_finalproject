# 首页点击效果说明

## 页签

- **Main Page**：当前页，深色下划线
- **Discussion**：指向 `faq.php`
- **Read**：当前页
- **View source**：官方编辑页
- **View history**：官方历史页

hover：文字变黑 + 浅灰背景；按下时背景更深（`:active`）。

## 蓝色文字

- **Browse** 后面五项、**Appendices** 那一行全部是链接，hover 变黑加下划线。
- Word of the day / Foreign word of the day / Behind the scenes 底部的
  “yesterday / About / Nominate / Leave feedback / tomorrow” 等也都是链接。
- 词条名（如 clachan）链接到 `items.php?q=clachan`。

## 截图对应的文件

- 正确页面：`D:\document\web_finalproject-work\index.php`
- 如果打开的是 `localhost/wiktionary/`，那里可能仍指向仓库原版（没有导航条），
  请确认 Apache 的 Alias 指向 `web_finalproject-work`。
