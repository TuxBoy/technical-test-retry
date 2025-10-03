install:
	php ./composer.phar install

run:
	php src/index.php

server:
	php -S localhost:8011 -t src src/router.php
