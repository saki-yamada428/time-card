# time-card

## 使用技術
php: 8.3  
Laravel: 12.*  
nginx: 1.21.1  
mysql: 8.0.26

#### ログイン認証技術
fortify

#### バリデーション技術
formrequest

## 環境構築
git clone  
PC上でDockerアプリを起動  

### Docker設定
docker-compose up -d --build  
docker-compose exec php bash  

### Laravelセットアップ
composer install  
cp .env.example .env

#### APP_KEY の作成
php artisan key:generate

#### 変更権限の付与
exit  
sudo chmod -R 777 *  
code .

#### .env の書き変え
APP_LOCALE=ja  
APP_FAKER_LOCALE=ja_JP

DB_CONNECTION=mysql  
DB_HOST=mysql  
DB_PORT=3306  
DB_DATABASE=laravel_db  
DB_USERNAME=laravel_user  
DB_PASSWORD="xxx" <- 記入

SESSION_DRIVER=file

### ダミーデータ作成
php artisan migrate  
php artisan db:seed

## 実装できなかった機能
CSV出力  
メール認証機能  
テスト全般