<?php
session_start();
if(isset($_POST['Login'])) {
    if(($_POST['nama']=="") && ($_POST['pass']=="")) {
        echo "User Name dan Password masih kosong"; session_destroy();
    } else {
        // user = naufal & password = "chocholatos3"
        if(($_POST['nama']=="naufal") and ($_POST['pass']=="chocholatos3")) {
            
        }
    }
}