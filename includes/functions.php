<?php

function cleanInput($data)
{
    return trim($data);
}

function redirect($location)
{
    header("Location: " . $location);
    exit();
}

?>