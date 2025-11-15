console.log("Hello World form script.js");
document.getElementById("viewForm").addEventListener("submit", function () {
  document.getElementById("viewRecordKey").value =
    document.getElementById("primaryKey").value;
});
