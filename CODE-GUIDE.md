# Wiktionary 复刻项目 · 代码说明（Part II）

本文件解释这个文件夹里的每一段代码「做什么、为什么这样做」。Part I 是纯静态页面；
Part II 把主页和 Contact us 两页改成 PHP 驱动，数据放进 XML，并在 Contact us
加了一个真正能提交、能存盘的留言表单（作业要求的 8 个动态功能里属于我们这两页的部分）。

- 组号：Group 4
- 组员：SHI Hau Yan (25532012)、Hui Ka Tung (25553258)、Huang Kin Ming (25531056)
- 日期：2026 年 12 月 5 日

> 注意：本文件夹是「主页 + Contact us」两页的可运行版本。其余 6 页（注册、登录、
> 忘记密码、条目列表、条目详情、FAQ）由组内其他同学负责，本目录不包含。

---

## 1. 目录结构

```
wiktionary-part2/
├── index.php                  主页
├── contact.php                Contact us + 留言表单
├── messages.php               后台：把留言从 XML 读出来列表显示（带 key）
├── README.md                  英文简介（给别人看）
├── CODE-GUIDE.md              本文件（中文代码说明）
├── .gitignore                 忽略运行期文件
├── css/
│   ├── bootstrap.min.css      Bootstrap 5.3.3（本地文件，不用 CDN）
│   ├── bootstrap-bridge.css   把 Bootstrap 调成参考站的样子（最后加载）
│   ├── style.css              两页共用的设计变量（颜色、字体）
│   ├── main.css               主页各区块的样式
│   ├── page.css               Contact us 的版式（目录栏、标题、正文、表单）
│   └── appearance.css         Appearance 面板 + 深色主题
├── js/
│   └── contact-form.js         表单的前端校验反馈
├── includes/
│   ├── appearance.php         Appearance 面板：渲染、保存、CSRF
│   ├── contents.php           从 XML 生成左侧目录
│   ├── contact-store.php      留言的写（wk_contact_save）与读（wk_contact_all）
│   └── links.php              data/links.xml → 蓝色链接的 <a href>
├── data/
│   ├── main-page.xml          主页会变的数据（条目数、每日一词……）
│   ├── languages.xml          「其他语言的 Wiktionary」五档
│   ├── sister-projects.xml    姊妹项目 13 个
│   ├── contact-us.xml         Contact us 左侧目录的章节列表
│   ├── links.xml              两页所有蓝色文字链接（id / url / 显示文字）
│   └── contact-messages.xml   留言表单存下来的记录（相当于一张表）
├── img/                       页面用到的图片
└── storage/sessions/          PHP session 的备用目录（服务器临时目录不可写时用）
```

被删掉的文件（未使用的样式表、未使用的 FAQ 数据、旧的 `problems/` 练习目录、
单独演示用的 `appearance.php`、没被引用的 logo）都移到了项目**外面**的
`D:\document\_archive\wiktionary-part2\`，方便需要时找回。

---

## 2. 怎么运行

### 2.1 XAMPP（课堂上演示用的方式）

1. 启动 XAMPP 的 Apache；
2. 让 `http://localhost/wiktionary-part2/` 指向本目录，两种做法任选：
   - 把整个文件夹放进 `C:\xampp\htdocs\`，访问 `http://localhost/wiktionary-part2/`；
   - 或者在 `C:\xampp\apache\conf\httpd.conf` 末尾加一行
     `Alias /wiktionary-part2 "D:/document/wiktionary-part2"`，再写一个
     `<Directory>` 允许访问（本机已这样配置）。
3. 打开 <http://localhost/wiktionary-part2/index.php> 和
   <http://localhost/wiktionary-part2/contact.php>。

要求：PHP 8.1+，开启 `simplexml`、`dom`、`mbstring`、`session`（XAMPP 默认全开）。

### 2.2 PHP 自带服务器（不想开 Apache 时）

```
C:\xampp\php\php.exe -S 127.0.0.1:8080 -t .
```

然后打开 <http://127.0.0.1:8080/index.php>。

---

## 3. 两个页面

### 3.1 index.php — 主页

**结构**：页签 → 横幅（标题、条目数、Browse、搜索框）→ 左栏简介 + 右栏三个卡片
→ 「其他语言的 Wiktionary」→ 姊妹项目 → Category → 语言数。

**PHP 部分**（文件开头）：

1. `require includes/appearance.php`，然后调用 `wk_appearance_handle_post('index.php')`。
   面板本身是普通 POST 表单，必须在输出任何 HTML 之前处理（它可能返回 303 跳转）。
2. 用 `simplexml_load_file()` 读三个数据文件；任一失败就 `http_response_code(500)`
   并退出，避免半张页面。
3. 把 XML 节点取出来：`$entryCount`、`$languageCount`、`$wordOfTheDay`、
   `$foreignWordOfTheDay`、`$languageGroups`、`$sisterProjects`。
4. 输出时一律 `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`，XML 里的文字不会变成标签。

**Bootstrap 用法**（Part II 要求）：

- 整页是 `container`（`<div class="container wk-shell">`）；
- 横幅、三个右栏盒子、「其他语言」盒子都是 `card`；
- 左栏/右栏是一行两列：`<div class="row wk-columns">` +
  `col-lg-5`（简介）+ `col-lg-7`（三个盒子）。

之所以还要一个 `wk-shell` / `wk-columns` 这样的自定义类：Bootstrap 的宽度、
间距、卡片圆角默认值和参考站对不上，`css/bootstrap-bridge.css` 里改了回来。

**搜索框**提交到 `https://en.wiktionary.org/wiki/Special:Search`——参考站就是
这么做的。

**蓝色文字都是真的链接**：地址不写在 `index.php` 里，而是在
`data/links.xml` 里一行一条：

```xml
<link id="thesaurus" url="https://en.wiktionary.org/wiki/Wiktionary:Thesaurus">Thesaurus</link>
```

页面里只写 `<?php echo wk_link('thesaurus'); ?>`，`includes/links.php` 负责
把 id 变成 `<a class="wk-link" href="..." target="_blank" rel="noopener">`。
`languages.xml` 的 `code` 属性（`fr` → `https://fr.wiktionary.org/`）、
`sister-projects.xml` 的 `url` 也按同样方式生成链接。点过的链接会变紫
（CSS `--wk-link-visited`），和参考站一致；新标签打开，所以演示页面不会
被替换掉。页签也是真的链接：`Main Page` / `Read` 回到本页，`Discussion` /
`View source` / `View history` 打开 en.wiktionary.org 上对应的页面。

**语言数**以前是写死的 `5,200 languages`，现在从 `data/main-page.xml` 的
`banner/languageCount` 读出来，属于作业要求的「数据来自 XML」修正。

### 3.2 contact.php — Contact us

**结构**：左侧目录 → 标题 → 页签 → 正文：
Important information（右侧浮图）→ General / Press / Copyright 灰盒 →
Public forums → Contact a user → **Send us a message 表单** → Category。

**目录从哪来**：`wk_render_contents(wk_contents_items('contact-us.xml'), ...)`
把 `data/contact-us.xml` 里的每个 `<section>` 变成一个菜单项，`id` 就是页面上的
锚点。所以新增「Send us a message」只要在 XML 里加一节，菜单自动多一项，
不需要改 PHP。

**表单的完整流程**：

1. 浏览器端：`required`、`type="email"`、`minlength="10"`、`maxlength` 都写在
   HTML 属性上；`js/contact-form.js` 在提交时调用 `checkValidity()`，不通过就把
   焦点移到第一个出错字段，并加上 Bootstrap 的 `was-validated` 类，让
   `invalid-feedback` 显示出来。
2. 服务器端（真正作数的检查）：`contact.php` 里逐项检查
   - 姓名必填、≤ 80 字符；
   - 邮箱必填、`filter_var(..., FILTER_VALIDATE_EMAIL)`、≤ 120 字符；
   - 留言必填、10–2000 字符；
   - CSRF token 与 cookie 一致。
   任何一项失败就带着原来的输入和错误清单重新显示页面（`alert-danger`）。
3. 全部通过：`wk_contact_save()` 把记录追加到 `data/contact-messages.xml`，
   同时在 session 里放一个"刚提交成功"的标记，然后
   `header('Location: contact.php#Send_a_message', 303)` 跳回本页
   （Post/Redirect/Get）。这样刷新页面不会重复存两条，页面顶部显示一次绿色
   `alert-success`；标记读完就删，所以在地址栏手动加参数也伪造不出成功提示。

**为什么先浏览器再服务器**：浏览器校验只是体验（少一次往返），关掉 JS 也能绕过，
所以真正拦数据的是服务器端；作业的要求也是「前后端都要做」。

**为什么用 PRG 而不是直接输出成功页**：表单 POST 成功后如果直接渲染，用户按 F5
就会再提交一次，XML 里会多一条重复留言。303 跳转把浏览器变回 GET 请求，问题消失。

---

## 4. includes/contact-store.php — 留言的存储层

只做一件事：把一条已校验的留言安全地追加到 XML 文件。

- `WK_CONTACT_MAX_NAME / MAX_EMAIL / MAX_MESSAGE`：长度上限，`contact.php`
  的 HTML 属性也用这三个常量，前后端不会各写一个数。
- `WK_CONTACT_TIMEZONE = 'Asia/Shanghai'`：XAMPP 的 `php.ini` 默认是
  Europe/Berlin，不加这句，澳门时间凌晨提交的记录会显示成前一天，看起来像 bug。
- `wk_contact_clean()`：统一换行、去掉 XML 1.0 不能表示的控制字符、`trim`、
  按字符数截断（有 mbstring 用 `mb_substr`），最后用
  `htmlspecialchars($v, ENT_XML1 | ENT_QUOTES)` 转义 `& < > " '`。
- `wk_contact_save()`：`fopen(..., 'c+b')` → `flock(LOCK_EX)` → 读到内存 →
  `SimpleXMLElement` 加一个 `<message>` → 用 `DOMDocument(formatOutput=true)`
  重新排版 → `ftruncate` + `fwrite` + `fflush` → 解锁。
  加锁是为了两个人同时提交时不会互相覆盖。

写入后的样子：

```xml
<messages>
  <message id="20261205-000735-b9cefa">
    <name>Ann &amp; Co</name>
    <email>ann@example.com</email>
    <body>...</body>
    <created>2026-12-05T00:07:35+08:00</created>
  </message>
</messages>
```

---

## 5. includes/appearance.php — Appearance 面板核心

- 三个选项组：`text`（small/standard/large）、`width`（standard/wide）、
  `color`（auto/light/dark）。
- 保存：普通 POST 表单；有 fetch 时回 204，否则 303 回原页。写 session，
  同时写一个 30 天的 cookie，所以在 PHP session 失效后设置仍然记得。
- CSRF：双提交 cookie。表单里带隐藏的 `csrf_token`，提交时和 cookie 对比。
- 渲染：`wk_appearance_render($page)` 输出右侧面板；面板里的单选按钮改变时用
  fetch 保存并刷新页面。
- 影响页面的方式：`<html data-text data-width data-theme>` 三个属性 +
  `css/appearance.css` 里的变量。`color=auto` 时跟随系统（`prefers-color-scheme`）。

---

## 6. includes/contents.php — 左侧目录

`wk_contents_items('contact-us.xml')` 读 XML，返回 `[['id'=>..,'title'=>..], ...]`；
`wk_render_contents()` 把它渲染成 `<ul>`，第一项固定是 `#Beginning`（回到页首）。
页面标题的 `id` 必须和 XML 里的 `id` 一模一样，否则点了没反应。

---

## 7. data/ 里的 XML

| 文件 | 谁在读 | 内容 |
| --- | --- | --- |
| `main-page.xml` | index.php | 条目数、语言数、每日一词、外文每日一词 |
| `languages.xml` | index.php | 五档语言列表（1,000,000+ / 100,000+ / 10,000+ / 1,000+ / 100+） |
| `sister-projects.xml` | index.php | 13 个姊妹项目（名称、简介、图标文件名） |
| `contact-us.xml` | contact.php | 目录章节（id + 标题） |
| `links.xml` | links.php | 蓝色链接：id、url、显示文字 |
| `contact-messages.xml` | contact-store.php | 表单提交的记录 |

XML 文件都要是 well-formed：标签成对、属性加引号、`&` 写成 `&amp;`。
`simplexml_load_file()` 返回 `false` 就说明文件坏了，页面会直接 500 并提示。

---

## 8. CSS 六个文件的分工

| 文件 | 作用 |
| --- | --- |
| `bootstrap.min.css` | 框架本体，不动 |
| `bootstrap-bridge.css` | 最后加载，只覆盖 Bootstrap 的容器宽度、列间距、卡片圆角/文字色 |
| `style.css` | 设计变量（`--wk-fg`、`--wk-link`、`--wk-box-bg` …） |
| `main.css` | 主页：页签、横幅、两栏、卡片、语言盒子、姊妹项目 |
| `page.css` | Contact us：目录栏、标题、页签、正文排版、灰盒、浮图、表单 |
| `appearance.css` | 面板本身 + 深色主题的变量替换 |

加载顺序很重要：`bootstrap.min.css` → 自有样式 → `appearance.css` →
`bootstrap-bridge.css`。bridge 必须最后，否则它会被框架覆盖。

两个页面的版式分成 **主内容 9 : Appearance 3**：`<body>` 加
`wk-appearance-in-grid`，正文放进 `col-lg-9`、Appearance 面板放进
`col-lg-3`。992px 以下自动上下堆叠，面板不会挤占正文；宽屏时面板在
`col-lg-3` 里做 `position: sticky`，不再是旧版那个固定 244px 的侧栏。

页面只有一条视觉规则：**蓝色 = 可以点**。正文里的词、目录、Appearance
面板的选项、两个 `hide`、`Look up`、页签都用 `--wk-link`，悬停变
`--wk-link-hover` 并加下划线，点过之后变 `--wk-link-visited`。页签里只有
**当前视图**（`Main Page` / `Read`、`Project page` / `Read`）保持正文色并带
粗下划线，因为它指向的就是本页。唯一例外是 Contact 页填蓝底的
`Send message` 按钮——白字在蓝底上才看得清，它的反馈用更深的底色表示。

深色主题不要写死颜色，用 `var(--wk-…)`；需要给某个区块换个深色值时，
在 `html[data-theme="dark"]` 和 `@media (prefers-color-scheme: dark)` 两处
都写（`data-theme="auto"` 时靠后者生效）。

---

## 9. JS

- `bootstrap.bundle.min.js`：本项目没有用到 Bootstrap 的交互组件（没有
  collapse / modal / dropdown），所以已经移出到
  `D:\document\_archive\wiktionary-part2\js\`；以后真要加组件再放回来。
  这样 `js/` 里只有一个真正被引用的文件。
- `contact-form.js`：提交时做 `checkValidity()`，失败就阻止提交并显示
  `invalid-feedback`。它只负责「让错误看得见」，真正的检查在 `contact.php`。

---

## 10. 后台页面 messages.php

作业要求的另一半是「留言要存进 XML」。存进去之后如果没人把它读出来，演示时
只能手动打开 XML 文件看，所以这里补了一个只读后台：

```
http://localhost/wiktionary-part2/messages.php?key=group4-messages
```

- 数据来源：`wk_contact_all()`（在 `includes/contact-store.php` 里），用
  `DOMDocument` 读 `data/contact-messages.xml`，**共用写留言时的同一把文件锁**，
  所以不会读到写一半的文件；返回顺序是最新在前。
- 访问控制：文件顶部 `const WK_MESSAGES_KEY = 'group4-messages';`，`$_GET['key']`
  不相等就直接 `403`。这是课程作业用的简易保护，不是登录系统；要换口令只改这一行。
- 只读：页面上没有任何能修改或删除留言的操作，空的 XML 会显示
  "No messages yet" 而不是报错。
- 版式：和两个前台页面共用同一套设计变量（`style.css` / `appearance.css`）
  和 `bootstrap-bridge.css`，但**不带 Appearance 面板**，所以
  `body.wk-admin` 里把 `padding-right: 244px` 关掉了，否则右边会空出一条。

## 11. 数据流小结

```
浏览器 GET /contact.php
        │
        ├─ includes/appearance.php  处理面板 POST（如有）
        ├─ includes/contents.php    读 data/contact-us.xml → 左侧目录
        └─ 输出 HTML（表单带 csrf_token）

浏览器 POST /contact.php（name, email, message, csrf_token）
        │
        ├─ CSRF 校验失败 → 带着错误重新显示
        ├─ 字段校验失败 → 带着错误 + 原输入重新显示
        └─ 全部通过 → includes/contact-store.php 追加到 data/contact-messages.xml
                      → session 里放一次性成功标记
                      → 303 跳转 contact.php#Send_a_message
                      → GET 页面显示一次绿色成功提示
```

---

## 12. 与课堂笔记对应的知识点

- 表单：`method="post"`、`name` 属性、`$_POST`、`htmlspecialchars()` 防 XSS；
- 校验：HTML5 `required` / `type="email"` / `minlength` + PHP `filter_var()`；
- 文件与 XML：`simplexml_load_file()`、`SimpleXMLElement`、`DOMDocument`、
  `fopen` / `flock` / `ftruncate`；
- 会话与跳转：`session_start()`、cookie、`header('Location: ...', 303)`；
- Bootstrap：`container` / `row` / `col-lg-*` / `card` / `form-control` /
  `invalid-feedback` / `alert`。

---

## 13. 当前取舍与已知限制

- **两页之间没有导航链接**：按组里定的方案，Part II 的两页不加 navbar/footer
  （参考站本身也没有），只保留右侧 Appearance 面板。演示时直接输入两个 URL。
- **图片是 SVG/PNG 静态资源**，不在 XML 里；XML 只存文字和图标的**文件名**
  （姊妹项目）。
- **留言只存不显示**：作业只要求写入 XML + 成功提示，没有要求后台查看页面；
  需要看时打开 `data/contact-messages.xml`。
- **深色主题**是加分项：作业不要求，但 Appearance 面板已经做了，就保证表单和
  提示框在深色下也看得清（这是 `bootstrap-bridge.css` 存在的原因之一）。
- **蓝色链接指向真实的 en.wiktionary.org**：断网时点开只会得到浏览器的错误页，
  但两页本身照常显示；链接一律 `target="_blank"`，不会把演示页面替换掉。
  页签同样可点：当前视图（`Main Page` / `Read`）回到本页，其余三个打开参考站。
- **时区**固定为 Asia/Shanghai 写进留言记录，保证提交时间与澳门时间一致。

---

## 14. 想改什么，去哪里

| 想改 | 改哪里 |
| --- | --- |
| 主页文字 / 每日一词 / 条目数 | `data/main-page.xml` |
| 主页语言列表 | `data/languages.xml` |
| 主页姊妹项目 | `data/sister-projects.xml` |
| Contact us 目录章节 | `data/contact-us.xml`（同时加页面上的 `<h2 id="...">`） |
| 表单字段 / 校验规则 | `contact.php` + `includes/contact-store.php` 的上限常量 |
| 表单外观 | `css/page.css` 的 `/* ---- Message form ---- */` 段 + `bootstrap-bridge.css` |
| 颜色 / 深色主题 | `css/style.css` 与 `css/appearance.css` 的变量 |
| 蓝色链接的地址 / 文字 | `data/links.xml`（页面里用 `wk_link('id')` 引用） |
| 面板选项 | `includes/appearance.php` 顶部的选项数组 |
