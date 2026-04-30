<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">

</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2 class="logo">CDC</h2>

            <ul>
                <li class="active">กฟภ.</li>
                <li>สายงาน</li>
                <li>ฝ่าย/กอง</li>
                <li>ผู้ดูแลระบบ</li>
            </ul>
        </div>

        <!-- Main -->
        <div class="main">

            <!-- Header -->
            <div class="header">
                <h1>การไฟฟ้าส่วนภูมิภาค กฟภ. ปี 2569</h1>
            </div>

            <!-- Cards -->
            <div class="cards">
                <?php $this->load->view('components/card', [
                    'title' => 'ผลการดำเนินงาน',
                    'description' => 'แสดงการดำเนินงานตามแผน',
                    'class' => 'card green'
                ]); ?>

                <?php $this->load->view('components/card', [
                    'title' => 'ติดตามการรายงานแผนฯ',
                    'description' => 'ติดตามผลรายงาน',
                    'class' => 'card yellow'
                ]); ?>

                <?php $this->load->view('components/card', [
                    'title' => 'จัดการแผนฯ',
                    'description' => 'แก้ไขข้อมูล',
                    'class' => 'card blue'
                ]); ?>

                <?php $this->load->view('components/card', [
                    'title' => 'ผู้ใช้งานหน่วยงาน',
                    'description' => 'จัดการ user',
                    'class' => 'card purple'
                ]); ?>

            </div>

        </div>

    </div>

</body>

</html>