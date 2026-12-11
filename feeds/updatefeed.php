<?php

require('util.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkid = $_POST["systemid"];
    $auth = $_POST["auth"];
    $url = checkURL($_POST["ntfy"]);
    $action = $_REQUEST["action"];

    $pkresponse = queryPK($pkid, $auth);

    if ($pkresponse[0] !== 200) {
        die("Error fetching PluralKit information." . $pkresponse[0]);
    } else {
        $sysdata = json_decode($pkresponse[1]);
        if ($sysdata->privacy === null) {
            die("Authorization token incorrect.");
        } else {
            if ($action === 'Create') {
                $add = addFeed($pkid, $url);
                if (!$add) {
                    die('Error connecting to database.');
                } else {
                    header('location: https://ntfykit.neartsua.me/success.html');
                    die();
                }
            } else {
                $remove = removeFeed($pkid);
                if ($remove === true) {
                    die("Removed " . $pkid . " from database.");
                } else if ($remove === 0) {
                    die("Couldn't find system ID in database.");
                } else {
                    die("Error connecting to database.");
                }
            }
        }
    }
}

?>