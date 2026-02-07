$(document).ready(function () {
    // =================== ดึงข้อมูลมาแสดง ==================
    select_user();//ตั้งชือฟังก์ชันในการดึง user
    function select_user() {//ตั้งชือฟังก์ชันในการดึง user
        var html ="";
        $.ajax({
            type: "post",
            url: "pages/user/action.php",//ส่งไปที่หน้าฐานข้อมูล user
            data: {
                fn: "select_user"//ส่งไปที่หน้าฐานข้อมูล user
            },
            dataType: "json",
            success: function (response) {
                let index = 1;
                $.each(response.data, function (i, user) {
                    if (user.role == 'person') {
                        var role = 'ประชาชน';
                    } else if (user.role == 'staff') {
                        var role = 'เจ้าหน้าที่';
                    } else {
                        var role = 'ผู้ดูแลระบบ';
                    }
                    html += `
                        <tr>
                            <td>${index++}</td>
                            <td>${user.username}</td>
                            <td>${user.fullname}</td>
                            <td>${user.email}</td>
                            <td>${user.phone}</td>
                            <td>${role}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit" data-id="${user.user_id}">แก้ไข</button>
                                <button class="btn btn-sm btn-danger delete" data-id="${user.user_id}">ลบ</button>
                            </td>
                        </tr>
                    `;
                });

                $("#tbody_user").html(html);
            }

        });
    }

    //================== ปุ่มเพิ่ม ==========================

    $("#btnAdd").click(function () {
        $("#user_id").val(""); //กล่องid
        $("#username").val(""); //กล่องเพิ่มชื่อ
        $("#password").val(""); //รหัสผ่าน
        $("#fullname").val(""); //ชื่อเต็ม
        $("#email").val(""); //อีเมล
        $("#phone").val(""); //เบอร์โทรศัพท์
        $("#role").val(""); //ประเภท

        $("#userModal").modal("show");//โชว์ modal
    });

    //================== ปุ่มแก้ไข ==========================

    $(document).on("click", ".edit", function () {
        let id = $(this).data("id");

        $.ajax({
            type: "post",
            url: "pages/user/action.php",
            data: {
                fn: "get_user",
                user_id: id
            },
            dataType: "json",
            success: function (res) {
                $("#user_id").val(res.data.user_id);//
                $("#username").val(res.data.username);//
                $("#password").val(res.data.password);//
                $("#fullname").val(res.data.fullname);//
                $("#email").val(res.data.email);//
                $("#phone").val(res.data.phone);//
                $("#role").val(res.data.role);//

                $("#userModal").modal("show");
            }
        });
    });

    //========================= ปุ่มบันทึก =====================

    $("#btnSave").click(function () {

        let user_id = $("#user_id").val();
        let fn = user_id ? "update_user" : "insert_user";//ฟังก็ชัน แก้ไข และเพิ่ม

        $.ajax({
            type: "post",
            url: "pages/user/action.php",
            data: {
                fn: fn,
                user_id: user_id, //ส่ง user_id ไปบันทึก
                username: $("#username").val(),//ส่ง user_name ไปบันทึก
                password: $("#password").val(), //ส่ง password ไปบันทึก
                fullname: $("#fullname").val(), //ส่ง fullname ไปบันทึก
                email: $("#email").val() ,//ส่ง email ไปบันทึก
                phone: $("#phone").val(), //ส่ง phone ไปบันทึก
                role: $("#role").val() //ส่ง role ไปบันทึก
            },
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    $("#userModal").modal("hide");
                    alert("บันทึกสำเร็จ");//แจ้งเตือนว่าบันทึกสำเร็จ
                    select_user();
                } else {
                    alert(res.message);
                }
            }
        });
    });

    //================= ปุ่มลบ ===================================

    $(document).on("click", ".delete", function () {
        let id = $(this).data("id");

        if (!confirm("ยืนยันการลบข้อมูล ?")) return;

        $.ajax({
            type: "post",
            url: "pages/user/action.php",
            data: {
                fn: "delete_user",
                user_id: id
            },
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    select_user();
                } else {
                    alert(res.message);
                }
            }
        });
    });

});