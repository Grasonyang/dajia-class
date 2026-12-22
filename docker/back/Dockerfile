# 後端（廚房）：Apache + PHP 8.2，和比賽的 XAMPP 8.2.12 同一個 PHP 大版本
FROM php:8.2-apache

# 裝上 mysqli，PHP 才能跟資料庫講話
RUN docker-php-ext-install mysqli

# 打開 mod_rewrite，.htaccess 的漂亮網址才有用
RUN a2enmod rewrite

# 上傳照片的大小上限，預設只有 2MB
RUN echo "upload_max_filesize=10M" > /usr/local/etc/php/conf.d/upload.ini

# 讓 Apache 用一般使用者的編號（1000）存檔，才寫得進我們的 images 資料夾
RUN usermod -u 1000 www-data
