<?php
// Q1 変数と文字列
$name = '安藤';
echo '私の名前は' . $name . 'です。';

// Q2 四則演算
$num = 5*4;

var_dump($num);
var_dump($num/2);

// Q3 日付操作
$time = date("Y年m月d日 H時i分s秒");

echo '現在時刻は、' . $time . 'です。';

// Q4 条件分岐-1 if文
$device = 'mac';
if ($device == 'windows'){
    echo 'こちらのOSは、windowsです。';
}elseif ($device == 'mac') {
    echo 'こちらのOSは、macです。';
}else{
    echo 'どちらでもありません。';
}

// Q5 条件分岐-2 三項演算子
$age =28;

$message = ($age >= 18) ? '成人です。' : '未成年です。';

echo($message);

// Q6 配列
$prefecture = ['栃木県', '茨城県', '群馬県', '神奈川県', '東京都', '埼玉県', '千葉県'];
{
echo $prefecture[2] .'と' . $prefecture[3] .'は、関東地方の都道府県です。';
}
// Q7 連想配列-1
$prefecture = ['栃木県', '茨城県', '群馬県', '神奈川県', '東京都', '埼玉県', '千葉県'];

$city = [
    '栃木県' => '宇都宮市',
    '茨城県' => '水戸市',
    '群馬県' => '前橋市',
    '神奈川県' => '横浜市',
    '東京都' => '新宿区',
    '埼玉県' => 'さいたま市',
    '千葉県' => '千葉市'
];

foreach ($city as $city) {
   
   echo $city . "\n";
}

// Q8 連想配列-2
$prefecture = ['栃木県', '茨城県', '群馬県', '神奈川県', '東京都', '埼玉県', '千葉県'];

$city = [
    '栃木県' => '宇都宮市',
    '茨城県' => '水戸市',
    '群馬県' => '前橋市',
    '神奈川県' => '横浜市',
    '東京都' => '新宿区',
    '埼玉県' => 'さいたま市',
    '千葉県' => '千葉市'
];


if ($city['埼玉県'] === 'さいたま市') {
    echo '埼玉県の県庁所在地は、' . $city['埼玉県'] . 'です。';
}

// Q9 連想配列-3
$prefecture = ['栃木県', '茨城県', '群馬県', '神奈川県', '東京都', '埼玉県', '千葉県'];

$city = [
    '栃木県' => '宇都宮市',
    '茨城県' => '水戸市',
    '群馬県' => '前橋市',
    '神奈川県' => '横浜市',
    '東京都' => '新宿区',
    '埼玉県' => 'さいたま市',
    '千葉県' => '千葉市',
    '愛知県' => '名古屋市',
    '大阪府' => '大阪市'
    ];


foreach ($city as $pref => $capital) {
    if (in_array($pref, $prefecture)) {
        echo $pref . 'の県庁所在地は、' . $capital . "です。\n";
    } else {
        echo $pref . "は関東地方ではありません。\n";
    }

// Q10 関数-1
function sayHi($name)
{
    echo $name . 'こんにちは。' . "\n";
}

 sayHi('金谷さん');
 sayHi('安藤さん');

// Q11 関数-2
function calcTaxInPrice($price)
{
    return ($price*1.1);
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price . '円の税込価格は、' . $taxInPrice . '円です。';


// Q12 関数とif文
function distinguishNum($number)
{
    if ($number % 2 === 0) {
        return $number . 'は偶数です。';
    }else{
        return $number . 'は奇数です。';
    }
}


echo distinguishNum(11) . "\n";
echo distinguishNum(24);

// Q13 関数とswitch文
function evaluateGrade($grade)
{
    switch ($grade) {
        case 'A':
        case 'B':    
            return '合格です。';
            
        case 'C':
            return '合格ですが追加課題があります。';
            
        case 'd':
            return '不合格です。';
            
        default:
            return '判定不明です。講師に問い合わせてください。';
    }
}


echo evaluateGrade('A') . "\n";
echo evaluateGrade('K');

?>