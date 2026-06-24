<?php

function getConexaoPDO():PDO{
    return new PDO('mysql:dbname=web;host=localhost;charset=utf8', 'root', '');
}