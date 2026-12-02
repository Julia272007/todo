<?php
namespace Deployer;
require 'recipe/laravel.php';

set('application', 'todo');
set('repository', 'https://github.com/TU_USUARIO_GITHUB/todo.git');
set('branch', 'main');
set('git_tty', true);

host('52.87.185.247')
    ->set('remote_user', 'jcalabuig-deployer')
    ->set('identity_file', '~/.ssh/id_rsa')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-jcalabuig/html');

after('deploy:failed', 'deploy:unlock');

// SOLO PARA EL PRIMER DESPLIEGUE (bórrala después):
task('artisan:migrate', function () {
    writeln('Skipping artisan:migrate');
});

task('reload:php-fpm', function () {
    run('sudo systemctl restart php8.5-fpm');
});
after('deploy', 'reload:php-fpm');
