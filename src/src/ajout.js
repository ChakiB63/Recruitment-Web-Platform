var i=0;
function ajout() {
    var a=document.createElement('label');
    var b = document.createElement('input');
    var c=document.createElement('label');
    var d = document.createElement('input');
    b.setAttribute("type","date");
    d.setAttribute("type","date");
    b.setAttribute("name","debut_exp"+i);
    d.setAttribute("name","fin_exp"+i);
    a.setAttribute("for", "debut_exp"+i);
    b.setAttribute("id","debut_exp"+i);
    c.setAttribute("for", "fin_exp"+i);
    d.setAttribute("id","fin_exp"+i);
    l1=document.createTextNode("DE: ");
    l2=document.createTextNode("JUSQU'A: ");
    a.appendChild(l1);
    c.appendChild(l2);
    i++;
}


/*
var r = document.createElement('span');
var y = document.createElement("INPUT");
y.setAttribute("type", "text");
y.setAttribute("placeholder", "Email");
var g = document.createElement("IMG");
g.setAttribute("src", "delete.png");
increment();
y.setAttribute("Name", "textelement_" + i);
r.appendChild(y);
g.setAttribute("onclick", "removeElement('myForm','id_" + i + "')");
r.appendChild(g);
r.setAttribute("id", "id_" + i);
document.getElementById("myForm").appendChild(r);*/