<?php
//parents
interface Notifikasi {
    public function kirim();
}
//child
class Email implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui Email";
    }
}
//child
class SMS implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui SMS";
    }
}
//child
class WhatsApp implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui WhatsApp";
    }
}
//object
$email = new Email();
$sms = new SMS();
$wa = new WhatsApp();

$email->kirim();
echo "<br>";

$sms->kirim();
echo "<br>";

$wa->kirim();

?>