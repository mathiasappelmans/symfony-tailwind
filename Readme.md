

Symfony 7 
	+ Tailwind 
	+ Mercure-Hub Real-time Push 
	+ Knp Paginator


// DEMO
- Launch xamp
- npm run watch
- php -S localhost:8000 -t public            (symfony server:start)  


// DEPLOYMENT 
(on remote server)

git pull 

composer install

npm i

npm run build



Documentation Mercure :    https://symfony.com/doc/current/mercure.html


add new image: 

- put it in public/images and call it in template like this 
	<img src="{{ asset('images/logo.svg')}}" class="h-10" alt="Logo" />

- sometimes is the builded image broken: just delete it in assets/images and refresh the page