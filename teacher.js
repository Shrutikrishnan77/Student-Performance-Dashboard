window.onload=function(){
    loadStudents();
};

/* LOAD STUDENTS */

function loadStudents(){

fetch("get_students.php")

.then(res=>res.json())

.then(data=>{

let tbody=document.querySelector("#studentTable tbody");

tbody.innerHTML="";

let pass=0;
let fail=0;

data.forEach(student=>{

let sem2=[
Number(student.oops2),
Number(student.eng2),
Number(student.maths2),
Number(student.fwt2),
Number(student.dsa2)
];

let isFail=sem2.some(m=>m<50);

if(isFail)
fail++;
else
pass++;

tbody.innerHTML+=`

<tr>

<td>${student.reg_no}</td>

<td>${student.name}</td>

<td>
${student.oops1},
${student.eng1},
${student.maths1},
${student.fwt1},
${student.dsa1}
</td>

<td>
${student.oops2},
${student.eng2},
${student.maths2},
${student.fwt2},
${student.dsa2}
</td>

<td>
<button
class="btn btn-danger"
onclick="deleteStudent(${student.id})">
Delete
</button>
</td>
</tr>

`;

});

document.getElementById("total").innerText=data.length;
document.getElementById("pass").innerText=pass;
document.getElementById("fail").innerText=fail;

/* PIE CHART */

if(window.myChart){
window.myChart.destroy();
}

window.myChart=new Chart(
document.getElementById("pieChart"),
{
type:"pie",
data:{
labels:["Pass","Fail"],
datasets:[{
data:[pass,fail]
}]
}
});

});

}

/* ADD STUDENT */

function addStudentDB(){

let formData=new FormData();

formData.append(
"reg",
document.getElementById("regNo").value
);

formData.append(
"name",
document.getElementById("name").value
);

formData.append(
"pass",
document.getElementById("password").value
);

formData.append(
"o1",
document.getElementById("oops").value
);

formData.append(
"e1",
document.getElementById("eng").value
);

formData.append(
"m1",
document.getElementById("maths").value
);

formData.append(
"f1",
document.getElementById("fwt").value
);

formData.append(
"d1",
document.getElementById("dsa").value
);

formData.append(
"o2",
document.getElementById("oops2").value
);

formData.append(
"e2",
document.getElementById("eng2").value
);

formData.append(
"m2",
document.getElementById("maths2").value
);

formData.append(
"f2",
document.getElementById("fwt2").value
);

formData.append(
"d2",
document.getElementById("dsa2").value
);

fetch("add_student.php",{
method:"POST",
body:formData
})

.then(res=>res.text())

.then(msg=>{

alert(msg);

loadStudents();

});

}

/* UPDATE ATTENDANCE */

function updateAttendance(){

let formData=new FormData();

formData.append(
"reg",
document.getElementById("ureg").value
);

formData.append(
"oops",
document.getElementById("uoops").value
);

formData.append(
"eng",
document.getElementById("ueng").value
);

formData.append(
"maths",
document.getElementById("umaths").value
);

formData.append(
"fwt",
document.getElementById("ufwt").value
);

formData.append(
"dsa",
document.getElementById("udsa").value
);

fetch("update_attendance.php",{
method:"POST",
body:formData
})

.then(res=>res.text())

.then(msg=>{

alert(msg);

});

}

/* TAB SWITCH */

function showTab(id){

document.querySelectorAll(".tab")
.forEach(tab=>{
tab.style.display="none";
});

document.getElementById(id)
.style.display="block";

}

function deleteStudent(id){

if(!confirm("Delete this student?")){
return;
}

let formData=new FormData();

formData.append("id",id);

fetch("delete_student.php",{
method:"POST",
body:formData
})

.then(res=>res.text())

.then(msg=>{

alert(msg);

loadStudents();

});

}