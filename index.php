<?php
$x=rand(1,3);
$image_path = "img/$x.jpg"; 
$alt_text = "$x-banner";
?>

<?php
$item_link = "-2026/index.php";
$item_list = array("A", "B", "C", "D");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous"
    />
    <link rel="stylesheet" href="css/23880208.css">

</head>
<body>
    <header>
        <div class="container-fluid" style="background-image: url('<?php echo $image_path; ?>')">
            <br><br><br><br>
        </div>
        <div>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="index.php">Home</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="https://class.e-learning.vn/">Moddle</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="https://docs.google.com/spreadsheets/d/1qiJMtk7jXoaSPgFI1_eHa4FaJ19X8A6p2q4HzitTHYg">Gsheet</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="https://www.facebook.com/groups/dttx.ltweb2.hk2.2526">FB group</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="https://www.facebook.com/duycuong.nguyen.756">My Facebook</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <div class="flexbox-container" style="display:flex;">
        <div class="sidebar" style="flex:1;">
            <h2>Thông tin cá nhân</h2>
            MSSV: 23880208 <br>
            Họ Tên: Nguyễn Duy Cường <br>
            Email 1: 23880208@student.hcmus.edu.vn <br>
            Email 2: ndcuong.geology@gmail.com <br>
            <h2>Ngày giờ máy chủ Web</h2>
            <?php
                echo date("Y-m-d H:i:s");
            ?>
            <h2>Ngày giờ trình duyệt</h2>
            <p id="client time"></p>
        </div>
        <div class="main" style="flex:1;">
            <div class="container mt-3">
                <h2>Danh sách bài tập</h2>
                <ul class="list-group">
                    <?php
                    for ($i = 0; $i<count($item_list); $i++)
                        {
                            echo("<a href=\"Baitap23880208/$item_list[$i]-2026\" class=\"list-group-item list-group-item-action\">Bài Tập $item_list[$i] </a>");
                        }
                    
                    ?>
                </ul>
            </div>
        </div>
    </div>
    <script>
        const d = new Date();
        document.getElementById("client time").innerHTML = d;
    </script>
</body>
</html>