<?php

// constants for easy access
define('USERAGENT', 'Neartsua (neartsua.me) PluralKit ntfy Feed Generator (ntfy.neartsua.me)');
define('PKAPIURL', 'https://api.pluralkit.me/v2/systems/');

$DBA = parse_ini_file('/var/www/configs/rsskitconfig.ini');

function queryPK($pkid, $option)
{
    $curl = curl_init();

    if ($option === 'front') {
        curl_setopt($curl, CURLOPT_URL, PKAPIURL . $pkid . '/fronters');
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    } else if ($option === 'sys') {
        curl_setopt($curl, CURLOPT_URL, PKAPIURL . $pkid);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    } else {
        curl_setopt($curl, CURLOPT_URL, PKAPIURL . $pkid);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization: ' . $option]);
    }
    curl_setopt($curl, CURLOPT_USERAGENT, USERAGENT);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($curl);
    $statuscode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    return [$statuscode, $response];
}

function pkDBConnect()
{
    global $DBA;

    $conn = new mysqli($DBA['rsskit_dbhost'], $DBA['rsskit_username'], $DBA['rsskit_password'], $DBA['rsskit_dbname']);
    $conn->set_charset('utf8mb4');
    // Check connection
    if ($conn->connect_error) {
        return false;
    } else {
        return $conn;
    }
}

function addFeed($pkid, $url)
{
    if (!ctype_alpha($pkid)) {
        return "invalid";
    }
    if (!strlen($pkid) == 5 && !strlen($pkid) != 6) {
        return "invalid";
    }
    $conn = pkDBConnect();
    if (!$conn) {
        return false;
    }
    $sql = "SELECT * FROM feeds WHERE pkid=?";
    $statement = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($statement, "s", $pkid);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    if (mysqli_num_rows($result) > 0) {
        return true;
    } else {
        $sql = "INSERT INTO feeds (pkid, date_created, last_fronter_id, subscribe_url) Values (?, CURDATE(), '', ?)";
        $statement = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($statement, "ss", $pkid, $url);
        $success = mysqli_stmt_execute($statement);
        if ($success) {
            return true;
        } else {
            return false;
        }
    }
}

function checkFeed($pkid)
{
    if (!ctype_alpha($pkid)) {
        return "invalid";
    }
    if (!strlen($pkid) == 5 && !strlen($pkid) != 6) {
        return "invalid";
    }
    $conn = pkDBConnect();
    if (!$conn) {
        return false;
    }
    $sql = "SELECT * FROM feeds WHERE pkid=?";
    $statement = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($statement, "s", $pkid);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    if (mysqli_num_rows($result) > 0) {
        return true;
    } else {
        return false;
    }
}

function removeFeed($pkid)
{
    if (!ctype_alpha($pkid)) {
        return "invalid";
    }
    if (!strlen($pkid) == 5 && !strlen($pkid) != 6) {
        return "invalid";
    }
    $conn = pkDBConnect();
    if (!$conn) {
        return false;
    }
    $sql = "SELECT * FROM feeds WHERE pkid=?";
    $statement = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($statement, "s", $pkid);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    if (mysqli_num_rows($result) > 0) {
        $sql = "DELETE FROM feeds WHERE pkid=?";
        $statement = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($statement, "s", $pkid);
        $success = mysqli_stmt_execute($statement);
        if ($success) {
            return true;
        } else {
            return false;
        }
    } else {
        return 0;
    }
}

function checkURL($string)
{
    if ($string === "" || $string === null) {
        return false;
    }

    $config = HTMLPurifier_Config::createDefault();
    $purifier = new HTMLPurifier($config);
    $clean_html = $purifier->purify($string);

    $bap = filter_var($clean_html, FILTER_SANITIZE_URL);

    return $bap;
}