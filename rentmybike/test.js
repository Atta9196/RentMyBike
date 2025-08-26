
    const url = "http://localhost/rentmybike/Server/api/login.php"; // Change this to your actual login.php URL
    
    try {
        const response = await fetch(url, {
            method: "POST",
            credentials: "include", // IMPORTANT: sends/receives cookies for sessions
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                username: "ted", // Change this
                password: "123456" // Change this
            })
        });

        const data = await response.json();
        console.log("Status Code:", response.status);
        console.log("Response Data:", data);
    } catch (error) {
        console.error("Error:", error);
    }
