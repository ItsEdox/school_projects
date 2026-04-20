var labels = [];
var innerdata = [];
var selname;

async function getFromAPI(url) {
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`Error: ${response.status}`);
        }

        const result = await response.json();
        return result;
    } catch (error) {
        console.error(error.message);
        return [error.message];
    }
}

function getName(select) {
    selname = select.options[select.selectedIndex].text;
}

function getQuick(names, data) {
    document.getElementById("data").innerHTML = "";
    for (let i = 0; i < data.length; i++) {

        // Get rid of any HTML tags before printing them
        names[i] = String(names[i]).replace(/<[^>]*>?/gm, '');

        if (typeof data[i] == "string")

            // Get rid of any HTML tags before printing them

            data[i] = String(data[i]).replace(/<[^>]*>?/gm, '');

        if (i == 0) {
            document.getElementById("results").innerText = `Name: `;
            document.getElementById("results").innerText += ` ${data[i]}`;
        } else if (Array.isArray(data[i])) {
            document.getElementById("data").innerHTML += `<tr><td><h3>${names[i]}</h3></td><td><ul id="${i}">`;
            for (let j = 0; j < data[i].length; j++) {
                data[i][j] = String(data[i][j]).replace(/<[^>]*>?/gm, '');
                document.getElementById(`${i}`).innerHTML += `<li><a href="#" onclick="getExtra(this.innerText)">${data[i][j]}</a></li>`;
            }
        } else if (String(data[i]).includes("https://")) {
            document.getElementById("data").innerHTML += `<tr><td><h3>${names[i]}</h3></td><td><ul><li><a href="#" onclick="getExtra(this.innerText)">${data[i]}</a></li></ul></td></tr>`;
        } else {
            document.getElementById("data").innerHTML += `<tr><td><h3>${names[i]}</h3></td><td><p>${data[i]}</p></td></tr>`;
        }
    }
}

function getProps(index) {
    getQuick(labels[index], innerdata[index]);
}

async function getExtra(url) {
    const cat = await getFromAPI(url);
    const names = Object.keys(cat);
    const data = Object.values(cat);
    getQuick(names, data);
}

async function getResults(url, box) {
    document.getElementById("temp").style.display = 'none';
    const cat = await getFromAPI(url);
    labels = [];
    innerdata = [];
    document.getElementById("data").innerHTML = "";
    document.getElementById("results").innerText = "Results For: " + selname;
    let j;
    for (let i = 0; i < cat.length; i++) {

        // turn object into array

        labels.push(Object.keys(cat[i]));
        innerdata.push(Object.values(cat[i]));

        // Search feature

        if ((box != "" && (innerdata[i][0].includes(box) === true)) || box == "") {
            innerdata[i][0] = String(innerdata[i][0]).replace(/<[^>]*>?/gm, '');
            document.getElementById("data").innerHTML += `<a href="#" onclick="getProps(${i})">${innerdata[i][0]}</a><br>`;
            j++;
        }
    }
    if (j <= 0) 
        document.getElementById("data").innerHTML = "<h3>No Results!</h3>";
}

async function main() {
    const url = "https://swapi.info/api";
    const cat = await getFromAPI(url);
    const names = Object.keys(cat);
    const links = Object.values(cat);
    if (names.length <= 0 || links.length <= 0)
        return;
    for (let i = 0; i < names.length; i++) {
        names[i] = (names[i].charAt(0).toUpperCase() + names[i].slice(1)).replace(/<[^>]*>?/gm, '');
        links[i] = String(links[i]).replace(/<[^>]*>?/gm, '');
        if (i == 0) 
            selname = names[i];
        document.getElementById("categories").innerHTML += `<option value="${links[i]}" name="${names[i]}">${names[i]}</option>`;
    }
}