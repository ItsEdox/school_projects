/*
 *
 *	Login Scripts
 *
*/ 

let logbut_element = document.getElementById("login-redirect");

// Javascript is weird

let logbut_title = document.getElementById("login-title");

function logbut_func(user_in, username){
    logbut_title.innerText = (user_in === false) ? "Not Logged In!" : "Logged in as: " + username;
    logbut_element.innerText = (user_in === false) ? "Login" : "Logout";
    logbut_element.addEventListener("click", function(){location.href = (user_in === false) ? "/login" : "/logout";});
}


