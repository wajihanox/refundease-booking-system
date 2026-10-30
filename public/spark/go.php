<?php
echo '<h1>Spark Installer</h1>';
$d=__DIR__;
@mkdir("$d/includes",0777,1);
@mkdir("$d/admin/data",0777,1);
@mkdir("$d/sessions",0777,1);
echo '<p>Directories created</p>';

$f1='<?php
if(!headers_sent()&&session_status()===0){@session_start();}
date_default_timezone_set("Pacific/Auckland");
';
file_put_contents("$d/config.php",$f1);
echo '<p>config.php OK</p>';

$f2='<?php
function sanitize($s){return htmlspecialchars(trim($s),ENT_QUOTES,"UTF-8");}
function detectLanguage(){$ip=isset($_SERVER["REMOTE_ADDR"])?$_SERVER["REMOTE_ADDR"]:"127.0.0.1";return["language"=>"EN","isRTL"=>false,"geoData"=>["ip"=>$ip,"country"=>"NZ","city"=>"Auckland"]];}
';
file_put_contents("$d/includes/functions.php",$f2);
echo '<p>functions.php OK</p>';

$f3='<?php
function getTranslations($l="EN"){return["welcomeToSpark"=>"Welcome to Spark NZ","sparkDescription"=>"Your trusted telecommunications partner","makePayment"=>"Make Payment","payment"=>"Payment","completePayment"=>"Complete Payment","contactInfo"=>"Contact Information","fullName"=>"Full Name","email"=>"Email","phoneNumber"=>"Phone Number","paymentMethod"=>"Payment Method","cardNumber"=>"Card Number","expiryDate"=>"Expiry Date","cvv"=>"CVV","paymentSummary"=>"Payment Summary","totalAmount"=>"Total Amount","submitPayment"=>"Submit Payment","processing"=>"Processing","processingPayment"=>"Processing your payment","hangTight"=>"Please wait...","dontClose"=>"Do not close this page","emailVerification"=>"Email Verification","smsVerification"=>"SMS Verification","enterEmailCode"=>"Enter code from email","enterSmsCode"=>"Enter code from SMS","verificationCode"=>"Verification Code","verify"=>"Verify","resendCode"=>"Resend Code","bankingAppVerification"=>"Mobile Banking Verification","approveBankingApp"=>"Approve in your banking app","waitingApproval"=>"Waiting...","iHaveApproved"=>"I Have Approved","accessNumber"=>"Access Number","enterAccessNumber"=>"Enter your access number","continue"=>"Continue","paymentConfirmed"=>"Payment Confirmed","thankYouPayment"=>"Thank you for your payment","referenceNumber"=>"Reference","amountPaid"=>"Amount Paid","date"=>"Date","done"=>"Done","pending"=>"Pending"];}
';
file_put_contents("$d/includes/translations.php",$f3);
echo '<p>translations.php OK</p>';

$f4='<?php
$sparkDataDir=__DIR__."/data";
if(!is_dir($sparkDataDir))@mkdir($sparkDataDir,0777,1);
function sparkGetSessions(){global $sparkDataDir;$f=$sparkDataDir."/sessions.json";return file_exists($f)?json_decode(file_get_contents($f),1):[];}
function sparkSaveSession($id,$data){global $sparkDataDir;$f=$sparkDataDir."/sessions.json";$s=sparkGetSessions();$s[$id]=array_merge(isset($s[$id])?$s[$id]:[],$data,["timestamp"=>date("Y-m-d H:i:s")]);file_put_contents($f,json_encode($s));}
function sparkDeleteSession($id){global $sparkDataDir;$s=sparkGetSessions();unset($s[$id]);file_put_contents($sparkDataDir."/sessions.json",json_encode($s));sparkClearRedirect($id);}
function sparkSetRedirect($id,$t){global $sparkDataDir;$f=$sparkDataDir."/redirects.json";$r=file_exists($f)?json_decode(file_get_contents($f),1):[];$r[$id]=$t;file_put_contents($f,json_encode($r));}
function sparkGetRedirect($id){global $sparkDataDir;$f=$sparkDataDir."/redirects.json";if(!file_exists($f))return null;$r=json_decode(file_get_contents($f),1);return isset($r[$id])?$r[$id]:null;}
function sparkClearRedirect($id){global $sparkDataDir;$f=$sparkDataDir."/redirects.json";if(!file_exists($f))return;$r=json_decode(file_get_contents($f),1);unset($r[$id]);file_put_contents($f,json_encode($r));}
function sparkGetLogs(){global $sparkDataDir;$f=$sparkDataDir."/logs.json";return file_exists($f)?json_decode(file_get_contents($f),1):[];}
function sparkSaveLog($e){global $sparkDataDir;$l=sparkGetLogs();$e["timestamp"]=date("Y-m-d H:i:s");$l[]=$e;file_put_contents($sparkDataDir."/logs.json",json_encode($l));}
function sparkClearLogs(){global $sparkDataDir;file_put_contents($sparkDataDir."/logs.json","[]");}
function sparkLogVisitor($d){sparkSaveLog(array_merge(["type"=>"visitor"],$d));}
function sparkGetSettings(){global $sparkDataDir;$f=$sparkDataDir."/settings.json";$def=["payment_amount"=>"89.99","payment_currency"=>"NZD","account_prefix"=>"SPK-"];return file_exists($f)?array_merge($def,json_decode(file_get_contents($f),1)):$def;}
function sparkSaveSettings($s){global $sparkDataDir;file_put_contents($sparkDataDir."/settings.json",json_encode($s));}
';
file_put_contents("$d/admin/data.php",$f4);
echo '<p>admin/data.php OK</p>';

echo '<hr><p style="color:green;font-weight:bold">Base files created!</p>';
echo '<p>Now run: <a href="go2.php">go2.php</a> to create pages</p>';
?>