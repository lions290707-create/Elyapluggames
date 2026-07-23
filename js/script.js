let tasks=[];

if(localStorage.getItem("tasks")){
    tasks=JSON.parse(localStorage.getItem("tasks"));
    render();
}

function save(){
    localStorage.setItem("tasks",JSON.stringify(tasks));
}

function addTask(){

let text=document.getElementById("task").value;

let date=document.getElementById("date").value;

if(text==="") return;

tasks.push({
text:text,
date:date,
done:false,
checked:false
});

save();

render();

document.getElementById("task").value="";
}

function render(){

let list=document.getElementById("list");

list.innerHTML="";

tasks.forEach((task,index)=>{

let li=document.createElement("li");

li.innerHTML=`

<input type="checkbox"
${task.checked?"checked":""}
onchange="checkTask(${index})">

<span
style="
text-decoration:${task.done?"line-through":"none"};
cursor:pointer;
"
onclick="doneTask(${index})">

${task.text}

(${task.date})

</span>

`;

list.appendChild(li);

});

}

function doneTask(index){

tasks[index].done=!tasks[index].done;

save();

render();

}

function checkTask(index){

tasks[index].checked=!tasks[index].checked;

save();

}

function deleteSelected(){

tasks=tasks.filter(task=>!task.checked);

save();

render();

}