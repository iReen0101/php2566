<h2>เพิ่มข้อมูลพนักงาน</h2>
<form action="./ins_emp.php" method="post">
    <label for="emp_no">รหัสพนักงาน</label>
    <input type="text" name="emp_no" id ="emp_no" placeholder="รหัสพนักงาน"><br> 
    <label for="emp_name">ชื่อพนักงาน</label>
    <input type="text" name="emp_name" id ="emp_name" placeholder="ชื่อพนักงาน"><br>
    <label for="pos">ตำแหน่งพนักงาน</label>
    <input type="text" name="pos" id ="pos" placeholder="ตำแหน่งพนักงาน"><br>  
    <label for="sal">เงินเดือน</label>
    <input type="text" name="sal" id ="sal" placeholder="เงินเดือนพนักงาน"><br> 
    <label for="far fa-calendar-alt">วันที่เข้าทำงาน</label>
    <input type="text" name="hire-date" id ="hire-date" placeholder="dd/mm/yyyy" ><br>
    
    <div class="search-box">
                <div class="form-group">
                    <label for="field">แผนก</label>
                    <select id="field" name="field" class="form-control">
                        <option value="dept_no">--เลือกแผนก--</option>
                        <option value="dept_name">IT</option>
                        <option value="dept_name">ACC</option>
                        <option value="dept_name">MKT</option>
                        <option value="dept_name">HR</option>
                    </select>
                </div>

        <input type="submit" value="Insert">
    </div>
</form>