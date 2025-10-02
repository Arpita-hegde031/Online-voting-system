<?php 
// header.php

// This file is purely for structure and styling.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Management App</title>
    <style>
        /* (Your CSS from the previous examples goes here, unchanged) */
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;}
        input[type="text"], input[type="password"], input[type="file"] { padding: 10px; margin: 5px 0 15px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; width: 100%; max-width: 300px; }
        #file-list { width: 100%; border-collapse: collapse; margin-top: 20px; }
        #file-list th, #file-list td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        #file-list th { background-color: #f2f2f2; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #0056b3; }
        .small-btn { padding: 5px 10px; font-size: 0.9em; background-color: #28a745; }
        .small-btn:hover { background-color: #1e7e34; }
        .msg { padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .progress-bar { height: 25px; background-color: #e9ecef; border-radius: 5px; margin-top: 15px; overflow: hidden; }
        .progress-bar-fill { height: 100%; background-color: #007bff; width: 0%; text-align: center; color: white; line-height: 25px; transition: width 0.1s; }
        .modal { position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); display: flex; justify-content: center; align-items: center; }
        .modal-content { background-color: white; padding: 30px; border-radius: 10px; max-width: 400px; text-align: center; }
    </style>
</head>
<body>