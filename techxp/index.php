<?php
// TechXP entry point. Deploy alongside the contents of docs/.
header('Content-Type: text/html; charset=UTF-8');
readfile(__DIR__ . '/index.html');
