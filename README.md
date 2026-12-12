# WordPress Theme Puma

![](https://static.fatesinger.com/2025/01/10eb5gy4cj9fvxag.png)

[中文版本](https://github.com/bigfa/Puma/blob/master/README_CN.md)

Puma is clean, unique and minimal content focus Blogging Theme perfect for bloggers. It is responsive means it will fit in various device of different size. It supports all type of post format. It is simple and it’s elegant.Theme options are directly incorporated with WordPress customizer itself.Sylva is suitable for any kind of personal or travel, hobby, tutorial blog.

Installing and customizing this theme is very easy. All required information are provided in documentation.

## Features

- Ready for latest version of WordPress.
- Post format support :Status,Image.
- 100% responsive
- Author info box below each article.
- Custom 404 error page.
- Translation Ready.
- Cross-Browser Compatibility Chrome, FireFox, Safari, IE9, IE10, IE11, Edge
- Image less design
- Ajax comment submit
- And more…

## Configuration

### super wide image

- set post thumbnail
- use `<p class=”with-img”></p>` tag
- insert image with image id

### Post words break

- set post thumbnail
- use `<!--more-->`

### set archive tempalte / link template / category template

new page,the choose custom template.

If you want to show gravatar in link template,add email in the note blank when you add or edit link.

## Update logs

### 6.1.0

- Security hardening: enforce capability checks, nonce verification, input sanitization, TLS verification for updates, and full output escaping across templates, AJAX handlers, and REST API routes
- Fix banner background selector (`.pHeader`), archive view tracking selector (`.pTerm--header`), and empty comment placeholder removal (`.pComment--empty`)
- Rewrite table of contents generator for balanced nesting across all heading levels (`h2`-`h6`)
- Improve reading time calculation with CJK (Chinese/Japanese/Korean) support
- Improve AJAX comment submission, error handling, friend icon matching, and keyboard accessibility
- Remove unused theme settings (`headcode`, `favicon`, `title_sep`, `no_reply_text`, `footer_sns`, `copyright`) and dead code
- Performance improvements: cache archive page HTML, remove `ORDER BY RAND()` queries, avoid duplicate `the_content` filtering, and move update checks to admin only
- Fix dark mode styles, mobile figure overflow, WordPress 6.7+ textdomain loading, Gulp build/watch scripts, and update translations

### 6.0.2

- add comment placeholder
- exclude status in relate posts
- style improvements
- update translation

### 6.0.1

- add microdata
- style improvements
- update translation

### 6.0.0

> [!IMPORTANT]
> scss class name has breaking changes

- style improvements
- add japanese support

### 5.2.0

- update translation

### 5.1.1

- add post read time
- update translation

### 5.1.0

- update translation
- add some filters

### 5.0.12

- bug fixed
- update translation

### 5.0.11

- bug fixed

### 5.0.10

- bug fixed

### 5.0.9

- add post tags archive template
- add `blockquote` style

### 5.0.8

- add postlike button
- add copy post permalink
- add config for related post

### 5.0.7

- add table and code style

### 5.0.6

- add post gallery styles
- add banner config
- add related status style
- add darkmode switch support
- update translation

### 5.0.5

- style improvement

### 5.0.4

- add related posts
- add gallery style

### 5.0.3

- upgrade seo performance
- remove unused css vars

### 5.0.2

- update translation

### 5.0.1

- fixed theme auto update error

### 5.0.0

- rebuild
- add category list template
- remove recommend plugins
- add theme setting panel
- add post view and like

### 4.0.1

- add dark mode config

### 4.0.0

- add dark mode support

### 3.0.4

- add marker pro support

### 2.1.9

- add post nav background image

### 2.1.8

- add sub-menu support
- change the like btn style

### 2.1.7

- add image zoom
- remove image post-format
- bug fixed

### 2.1.6

- fixed getting update error

### 2.1.5

- add site logo support

### 2.1.4

- add function get site created date

### 2.1.3

- bug fixed

### 2.1.2

- add translation support
- add plugin installer

### 2.1.1

- add theme auto update
- add instagram template
- bug fixed and performance improved

### 2.1.0

- add search form and search template
- refactory functions.php
- remove zoom.js
- add social share button
- add sticky post icon
- redesign the 404 page
- bug fixed and performance improved

### 2.0.5

- add post nav
- fixed comment avatar rotate bug

### 2.0.4

- add image post format
- css hack
- fixed empty page when wordpress version lower than 4.4

### 2.0.3

- recover comment fields

### 2.0.2

- add term like

### 2.0.1

- add basic wordpress css style
- bug fixed

### 2.0.0

- init
