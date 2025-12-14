<?php
return [
  'db' => [
    'dsn' => 'mysql:host=127.0.0.1;dbname=scholarship_db;charset=utf8mb4',
    'user' => 'root',
    'pass' => '',
    'options' => [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  ],
  'upload_dir' => __DIR__ . '/public/uploads'
];
?>