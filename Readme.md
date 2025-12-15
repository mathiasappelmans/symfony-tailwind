
## Symfony 7 
	+ Tailwind                         	Tailwind needs Encore-Webpack to build, not Asset-Mapper
	+ Mercure-Hub Real-time Push 
	+ Messenger async queueing
	+ Knp Paginator

## DEMO local
- composer install
- npm install
- Launch xamp (see .env for database config)
- npm run watch
- php -S localhost:8000 -t public            OR symfony server:start  

## DEPLOYMENT on VPS

git pull 
composer install
npm i
npm run build

## Mercure 
https://symfony.com/doc/current/mercure.html


## MailPit
- download mailpit.exe (https://github.com/axllent/mailpit/releases/tag/v1.21.8)
- put it in the bin directory 
- ./bin/mailpit
- localhost:8025   (client port)
- configure .env : MAILER_DSN=smtp://localhost:1025  (mailpit sending port)
