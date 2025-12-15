<?php
// Q1 tic-tac問題
for ($num = 1; $num <= 100; $num++){
    if ($num % 4 === 0 && $num % 5 === 0){
        echo "tic-tac \n";
    }elseif ($num % 4 === 0){
        echo "tic \n";// code...
    }elseif($num % 5 === 0){
        echo "tac \n";
    }else{
        echo $num . "\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

  //問題1
  echo $personalInfos [1] ['name'] . 'の電話番号は、' . $personalInfos [1] ['tel'] . 'です。';
  //問題2
$number = 1;
foreach ($personalInfos as $info){
    echo $number . '番目の'. 
    $info['name']. 'のメールアドレスは'. 
    $info['mail']. 'で、電話番号は'. 
    $info['tel']. "です。\n";
    
    $number++;
}
  //問題3
$agelist = [25, 30, 18];
foreach ($personalInfos as $index => $info) {
    $personalInfos[$index] ['age'] = $agelist[$index];
}

var_dump($personalInfos);
// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

$yamada = new Student('120', '山田');

echo '学籍番号'. $yamada->studentId. '番の生徒は'. $yamada->studentName. 'です。';
// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($zyugyo)
    {
        echo $this->studentName . 'は' . $zyugyo . 'の授業に参加しました。学籍番号：' . $this->studentId;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');
// Q5 定義済みクラス
  //問題1
$date = new datetime ('2025-12-15');
$date->modify('-1 month');
echo $date->format('Y-m-d');
  //問題2
$today = new datetime();
$baseDate = new datetime('1992-04-25');
$diff = $today->diff($baseDate);
echo 'あの日から'. $diff->days. '日経過した。';
?>