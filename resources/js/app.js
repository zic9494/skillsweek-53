import './bootstrap';
var key=document.getElementById("key");
key.onclick=function(){
    var img=document.getElementById("img");
    var captch=document.getElementById("CAPTCH");
    var xhr=new XMLHttpRequest;
    xhr.open("get","/rendom");
    xhr.send();
    xhr.onload=function(){
        img.src="/Captcha_Img/"+xhr.responseText;
        captch.value=xhr.responseText;
    }
}