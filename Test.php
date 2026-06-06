<?php
echo getenv('DB_DRIVER');
echo $_ENV['DB_DRIVER'] ?? 'niet in _ENV';
echo $_SERVER['DB_DRIVER'] ?? 'niet in _SERVER';