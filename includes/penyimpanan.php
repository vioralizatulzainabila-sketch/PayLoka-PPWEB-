<?php
define('FOLDER_DATA', dirname(__DIR__) . '/data/');

function bacaJson($nama)
{
    $file = FOLDER_DATA . $nama;
    if (!file_exists($file)) return [];

    return json_decode(file_get_contents($file), true) ?: [];
}

function tulisJson($nama, $isi)
{
    if (!is_dir(FOLDER_DATA)) mkdir(FOLDER_DATA, 0777, true);

    file_put_contents(FOLDER_DATA . $nama, json_encode($isi, JSON_PRETTY_PRINT), LOCK_EX);
}