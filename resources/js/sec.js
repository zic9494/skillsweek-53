import './bootstrap';
var stop_id
document.getElementById("keep_using").onclick=()=>time_add()
document.getElementById("time_config").onclick=()=>time_config()
window.onload=function(){
    reciprocal()
    stop_id=setInterval(()=>reciprocal(),1000);
    document.cookie="stop_id="+stop_id+";";
}
function get_cookie(kind){
    let decodeCookie=decodeURIComponent(document.cookie)
    let piece=decodeCookie.split(";")
    for (var i=0;i<piece.length;i++){
      var data=piece[i].split("=")
      while (data[0].charAt(0)==' ')data[0]=data[0].substring(1)  
      if (data[0]==kind)return data[1]
    }
    return 0
}
function time_out() {
    var time=document.getElementById("sec");
    var show=document.getElementById("times_up");
    let text = "時間到本網頁將自動登出，是否需要繼續使用?";
    show.innerHTML="<h1>"+text+"</h1><button id='yes'>是</button><button id='no'>否</button>";
    var Stop_id=setTimeout(()=>document.location.href="/",5000);
    document.getElementById("yes").onclick=function(){
        time.innerHTML="-1";
        show.innerHTML="";
        console.log(Stop_id);
        clearTimeout(Stop_id);
        var stop_id=setInterval(()=>reciprocal(),1000);
    }
    document.getElementById("no").onclick=function(){document.location.href="/";}
}

function reciprocal(){
    var time=parseInt(document.getElementById("sec").innerHTML);
    var limit_time
    if (time==-1){
        limit_time=parseInt(get_cookie("time_count"));
        if (limit_time==0){
            document.cookie="time_count=60;";
            limit_time=60;
        }
        document.getElementById("sec").innerHTML=limit_time;
        reciprocal()
    }else if( time == 0 ){
        time_out();
        clearInterval(stop_id);
    }else{
        document.getElementById("sec").innerHTML=time-1+" 秒";
    }

}
function time_config(){
    clearInterval(stop_id);
    document.getElementById("time_work").innerHTML="<p>將於幾秒後登出</p><input type='number' id='limit_time'/><br><button id='time_setup'>確定</button>"
    document.getElementById("time_setup").onclick=()=>time_counting();
    document.addEventListener("keypress",(event)=>{
      if(event.code=="Enter")time_counting();
    })
}
function time_counting(){
    let limit_time=document.getElementById("limit_time").value;
    document.cookie="time_count="+limit_time+";";
    document.getElementById("time_work").innerHTML='<p id="reciprocal">距離強制登出還有 <p id="sec">-1 秒</p></p>'
    stop_id=setInterval(()=>reciprocal(),1000);
    document.cookie="stop_id="+stop_id+";";
    document.getElementById("time_work").innerHTML+='<button id="time_config">時間控制</button><button id="keep_using">繼續使用</button>'
    document.getElementById("keep_using").onclick=()=>time_add();
    document.getElementById("time_config").onclick=()=>time_config()
}
function time_add(){
    clearInterval(stop_id);
    let time=document.getElementById("sec");
    let limit_time=parseInt(get_cookie("time_count"));
    let now_time=time.innerHTML;
    now_time=parseInt(now_time.slice(0,-2))
    time.innerHTML=now_time+limit_time+" 秒";
    stop_id=setInterval(()=>reciprocal(),1000);
    document.cookie="stop_id="+stop_id+";";
}