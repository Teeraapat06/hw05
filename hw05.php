<?php
function splitThaiName($fullName)
{
    $prefixes = [
        "นาย","นาง","นางสาว","เด็กชาย","เด็กหญิง",
        "น.ส.","ด.ช.","ด.ญ.","ร.ต.ต.","ด.ต.","มรว.","ผศ.","ดร."
    ];

    $result = ["prefix"=>"","firstname"=>"","lastname"=>""];

    $fullName = trim(preg_replace('/\s+/', ' ', $fullName));

    usort($prefixes, function ($a, $b) {
        return mb_strlen($b,'UTF-8') - mb_strlen($a,'UTF-8');
    });

    foreach ($prefixes as $p) {
        $len = mb_strlen($p,'UTF-8');
        if (mb_substr($fullName,0,$len,'UTF-8') === $p) {
            $result['prefix'] = $p;
            $fullName = ltrim(mb_substr($fullName,$len,null,'UTF-8'));
            break;
        }
    }

    $parts = explode(' ', $fullName);

    if (count($parts) === 1) {
        $result['firstname'] = $parts[0];
        return $result;
    }

    $result['firstname'] = $parts[0];
    $result['lastname'] = implode(' ', array_slice($parts,1));
    return $result;
}

$data = ["prefix"=>"","firstname"=>"","lastname"=>""];

if (isset($_POST['fullname'])) {
    $data = splitThaiName($_POST['fullname']);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แยกชื่อ-สกุล</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;600;700&display=swap');

body{
    margin:0;
    font-family:'Noto Sans Thai',sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#dbeafe,#f0fdf4);
}

.wrapper{
    width:100%;
    max-width:780px;
    padding:20px;
}

.card{
    background:#ffffffdd;
    backdrop-filter:blur(10px);
    border-radius:22px;
    padding:32px;
    box-shadow:0 25px 45px rgba(0,0,0,.12);
}

h1{
    margin:0;
    font-size:26px;
    color:#1e3a8a;
}

.subtitle{
    margin-top:6px;
    font-size:14px;
    color:#64748b;
}

.form-section{
    margin-top:26px;
    padding:22px;
    border-radius:18px;
    background:#fff;
}

.row{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    color:#475569;
}

.input-group{
    display:flex;
    gap:12px;
}

input[type="text"]{
    width:100%;
    padding:13px 14px;
    border-radius:14px;
    border:1px solid #e5e7eb;
    font-size:15px;
}

input[readonly]{
    background:#f8fafc;
}

button{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    border:none;
    border-radius:999px;
    padding:0 26px;
    font-weight:600;
    cursor:pointer;
    box-shadow:0 10px 20px rgba(37,99,235,.35);
    transition:.2s;
}

button:hover{
    transform:translateY(-2px);
}

.result{
    margin-top:26px;
    padding-top:20px;
    border-top:1px dashed #e5e7eb;
}

.result-title{
    font-weight:600;
    margin-bottom:14px;
    color:#0f172a;
}

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}

@media(max-width:640px){
    .grid{grid-template-columns:1fr}
}
</style>
</head>

<body>
<div class="wrapper">
<div class="card">

<h1>โปรแกรมแยกชื่อ-สกุล</h1>
<p class="subtitle">กรอกชื่อ-สกุลเต็ม (รวมคำนำหน้า) เพื่อแยกข้อมูลอัตโนมัติ</p>

<div class="form-section">
<form method="post">
    <div class="row">
        <label>ชื่อ-สกุล</label>
        <div class="input-group">
            <input type="text" name="fullname" placeholder="เช่น นายสมชาย ใจดี"
            value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname'],ENT_QUOTES,'UTF-8') : '' ?>">
            <button type="submit">แยกข้อมูล</button>
        </div>
    </div>
</form>
</div>

<div class="result">
    <div class="result-title">ผลลัพธ์</div>
    <div class="grid">
        <div>
            <label>คำนำหน้า</label>
            <input type="text" readonly value="<?= htmlspecialchars($data['prefix'],ENT_QUOTES,'UTF-8') ?>">
        </div>
        <div>
            <label>ชื่อ</label>
            <input type="text" readonly value="<?= htmlspecialchars($data['firstname'],ENT_QUOTES,'UTF-8') ?>">
        </div>
        <div>
            <label>สกุล</label>
            <input type="text" readonly value="<?= htmlspecialchars($data['lastname'],ENT_QUOTES,'UTF-8') ?>">
        </div>
    </div>
</div>

</div>
</div>
</body>
</html>
