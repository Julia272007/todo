<?php
namespace Deployer;
require 'recipe/laravel.php';

set('application', 'todo');
set('repository', 'https://github.com/Julia272007/todo.git');
set('branch', 'main');
set('git_tty', true);

host('52.87.185.247')
    ->set('remote_user', 'jcalabuig-deployer')
    ->set('identity_file', '~/.ssh/id_rsa')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-jcalabuig/html');

after('deploy:failed', 'deploy:unlock');

after('artisan:migrate', function () {
	writeln('Skipping artisan:migrate');
});
task('reload:php-fpm', function () {
    run('sudo systemctl restart php8.4-fpm');
});
after('deploy', 'reload:php-fpm');
