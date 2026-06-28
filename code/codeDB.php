<?php
function getclasses(){
    global $db;
    $query="select * from classes";
    $rs=$db->query($query);
    return $rs->fetchAll();    
}

function signInCheck($email,$pwd){
    global $db;
    $query="select * from trainees where  cemail= '" .$email. "' and cpwd='".$pwd."'";
    $rs=$db->query($query);
    if($rs)
    return $rs->fetch();    
    else
    return "";
}

function getTraineeInfo($cemail){
    global $db;
    $query="select * from trainees where cemail = '".$cemail."'";
    $rs=$db->query($query);
    return $rs->fetch();    
}

function getTrainerInfo($tid){
    global $db;
    $query="select * from trainers where tid = ".$tid;
    $rs=$db->query($query);
    return $rs->fetch();    
}

function insert($data){
    global $db;
    $query="insert into trainees (cname,ccontact,cadd,cemail,cpwd)
     values ('"
    .$data['cname']."','"
    .$data['ccontact']."','"
    .$data['cadd']."','"
    .$data['cemail']."','"
    .$data['cpwd']."')";
    $rs=$db->exec($query);
    return $rs;
}


?>