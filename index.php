<?php 

$eligible = "";
$isEligible = false;
$age = "";
$name = "";
if(isset($_POST["date"] )&& isset($_POST["name"])){
        $name = htmlspecialchars($_POST["name"]);
        $birthDate = new DateTime($_POST["date"]);
        $age = $birthDate->format("m-d-y");
        $today = new DateTime();
        $today->modify('-18 years');
        
    if($birthDate<=$today){
        $eligible = "<p style ='color:green'>Success</p>";
        $isEligible = true;
    }
    else{
        $eligible = "You are not eligible to sign up";
        $isEligible = false;
    }
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        h1{
            background-color: white;
            border-radius: .5rem;
            text-align: center;
        }
        .main{
            background-color: #7894ea;
            border-radius: 1rem;
            padding: 2rem 1rem;
        }
        form{
            padding: 1rem;
            
        }
        input,label{
            width: 100%;
            margin-top: 1rem;
            margin-bottom: 1rem;
            padding: .5rem;
            font-size: 1.2rem;
            border-radius: .2rem;
            border: none;
        }
        label{
            font-weight: bold;
            font-size: 1.5rem;
        }
        .sub{
            background-color: #5f41d5;
            color: white;
            border: none;
            cursor: pointer;
            padding: .6rem;
            border-radius: .5rem;
        }
        .sub:hover{
            background-color: #442aab;
        }
        p{
            font-weight: bold;
            color: red;
        }
        .result{
            background-color: #ffffff;
            width: 100%;
            height: 200px;
            border-radius: 1rem;
            padding: 1rem;
            font-size: 1.2rem;
        }
        .result p{
            color: black;
        }
    </style>
</head>
<body>
    <div class="main">
        <h1>Age Verification</h1>
        <form action="" method="POST">
            <label for="">Name</label>
            <input type="text" name="name" placeholder="your name.." required>
            <label for="">Birth</label>
            <input type="date" name="date" placeholder="your age.." required>
            <p><?php echo $eligible ?></p>
            <input class="sub" type="submit" value="SIGN UP">
        </form>
        <?php if($isEligible):?>
            <div class="result">
                <p><?php echo "Name: $name <br>Birthdate: $age" ?></p>
            </div>
        <?php endif; ?>
    </div>
    
</body>
</html>