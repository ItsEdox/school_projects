/*
 *
 *	Sliding motion for paint calc
 *
*/


let index = 0;
let max = 2; // max buttons minus 1

document.getElementById("content-but-0").addEventListener("click", nextContent);

for (i = 0; i < (max + 1); i++) {
    document.getElementById("content-but-" + i).style.margin = 'auto';
    document.getElementById("content-but-" + i).style.height = '40px';
}

function calcPaint(w, l, h, spr, cot) {
    const surface_area = 2 * ((l * w) + (l * h) + (h * w));
    return Math.round((surface_area / spr) * cot);
}

const userInput = {};
const displayValue = {};

function nextContent() {
    document.getElementById("content-but-" + index).removeEventListener("click", nextContent);
    if (index == 0) {
        let next_page = document.getElementById("page-" + index);
        next_page.style.display = 'block';
        document.getElementById("content-but-" + (index + 1)).addEventListener("click", nextContent);
    } else if (index == 1) {
        userInput.w = document.getElementById("width").value;
        userInput.l = document.getElementById("length").value;
        userInput.h = document.getElementById("height").value;
        userInput.spr = document.getElementById("spread").value;
        userInput.cot = document.getElementById("num_of_coats").value;
        displayValue.get = document.getElementById("invis-result");
        displayValue.head = document.getElementById("header_result");
        displayValue.submit = document.getElementById("content-but-2");
        displayValue.get.value = calcPaint(userInput.w, userInput.l, userInput.h, userInput.spr, userInput.cot);
        displayValue.get.style.display = 'block';
        displayValue.head.style.display = 'block';
        displayValue.submit.style.display = 'block';
    } else {
        return;
    }
    index++;
}