window.onload = function () {

let regNo = localStorage.getItem("regNo");

fetch("student_data.php?regNo=" + regNo)

.then(res => res.json())

.then(student => {

if(student.error){
    alert(student.error);
    return;
}

/* NAME */

document.getElementById("studentName").innerHTML =
"Welcome " + student.name;

/* SEMESTER 1 */

let sem1 = [
Number(student.oops1),
Number(student.eng1),
Number(student.maths1),
Number(student.fwt1),
Number(student.dsa1)
];

let total1 = sem1.reduce((a,b)=>a+b,0);
let avg1 = (total1/5).toFixed(2);

/* SEMESTER 2 */

let sem2 = [
Number(student.oops2),
Number(student.eng2),
Number(student.maths2),
Number(student.fwt2),
Number(student.dsa2)
];

let total2 = sem2.reduce((a,b)=>a+b,0);
let avg2 = (total2/5).toFixed(2);

/* DISPLAY TOTAL */

document.getElementById("total").innerHTML =
`
Semester 1 : ${total1}<br>
Semester 2 : ${total2}
`;

/* DISPLAY AVERAGE */

document.getElementById("avg").innerHTML =
`
Semester 1 : ${avg1}<br>
Semester 2 : ${avg2}
`;

/* STATUS */

let allMarks = [...sem1,...sem2];

let status = allMarks.some(m => m < 50)
? "Fail"
: "Pass";

document.getElementById("status").innerText = status;

document.getElementById("status").style.color =
status === "Pass" ? "green" : "red";

/* CHART */

new Chart(document.getElementById("chart"), {

type:"bar",

data:{

labels:[
"OOPS",
"English",
"Maths",
"FWT",
"DSA"
],

datasets:[

{
label:"Semester 1",
data:sem1,
backgroundColor:"#7f8cff"
},

{
label:"Semester 2",
data:sem2,
backgroundColor:"#84dcc6"
}

]

},

options:{
responsive:true
}

});

/* ATTENDANCE */

let attendanceHTML = `

<div class="card p-3 mb-3">
<h5>OOPS Attendance</h5>
<div class="progress">
<div class="progress-bar bg-success"
style="width:${student.att_oops}%">
${student.att_oops}%
</div>
</div>
</div>

<div class="card p-3 mb-3">
<h5>English Attendance</h5>
<div class="progress">
<div class="progress-bar bg-info"
style="width:${student.att_eng}%">
${student.att_eng}%
</div>
</div>
</div>

<div class="card p-3 mb-3">
<h5>Maths Attendance</h5>
<div class="progress">
<div class="progress-bar bg-warning"
style="width:${student.att_maths}%">
${student.att_maths}%
</div>
</div>
</div>

<div class="card p-3 mb-3">
<h5>FWT Attendance</h5>
<div class="progress">
<div class="progress-bar bg-danger"
style="width:${student.att_fwt}%">
${student.att_fwt}%
</div>
</div>
</div>

<div class="card p-3 mb-3">
<h5>DSA Attendance</h5>
<div class="progress">
<div class="progress-bar bg-primary"
style="width:${student.att_dsa}%">
${student.att_dsa}%
</div>
</div>
</div>

`;

document.getElementById("attendanceCards").innerHTML =
attendanceHTML;

/* ACHIEVEMENTS */

let avgSem1 = total1 / 5;
let avgSem2 = total2 / 5;

let achievements = "";

/* TOP PERFORMER */

if(avgSem2 >= 85){

achievements += `
<div class="card p-3 mb-3">
🏆 <b>Top Performer</b><br>
Semester 2 Average: ${avgSem2.toFixed(2)}
</div>
`;

}

/* BEST ATTENDANCE */

let avgAttendance = (

Number(student.att_oops) +
Number(student.att_eng) +
Number(student.att_maths) +
Number(student.att_fwt) +
Number(student.att_dsa)

) / 5;

if(avgAttendance >= 90){

achievements += `
<div class="card p-3 mb-3">
🎯 <b>Best Attendance</b><br>
Attendance: ${avgAttendance.toFixed(0)}%
</div>
`;

}

/* MOST IMPROVED */

if((avgSem2 - avgSem1) >= 10){

achievements += `
<div class="card p-3 mb-3">
📈 <b>Most Improved</b><br>
Improvement: ${(avgSem2-avgSem1).toFixed(2)} Marks
</div>
`;

}

/* CONSISTENT PERFORMER */

if(sem2.every(m => m >= 75)){

achievements += `
<div class="card p-3 mb-3">
⭐ <b>Consistent Performer</b><br>
All Semester 2 subjects above 75
</div>
`;

}

/* NO ACHIEVEMENTS */

if(achievements === ""){

achievements = `
<div class="card p-3">
No achievements earned yet.
</div>
`;

}

document.getElementById("achievementCards").innerHTML =
achievements;

})

.catch(err => {

console.log(err);

alert("Error loading student data");

});

};

/* SECTION SWITCH */

function showSection(id){

document.querySelectorAll(".section")
.forEach(s => s.style.display = "none");

document.getElementById(id).style.display = "block";

}

/* PDF DOWNLOAD */

function downloadPDF(){

html2pdf()
.from(document.body)
.save("Result.pdf");

}

function changePassword(){

let formData=new FormData();

formData.append(
"reg",
localStorage.getItem("regNo")
);

formData.append(
"oldPass",
document.getElementById("oldPass").value
);

formData.append(
"newPass",
document.getElementById("newPass").value
);

fetch("change_password.php",{
method:"POST",
body:formData
})

.then(res=>res.text())

.then(msg=>{

alert(msg);

});

}