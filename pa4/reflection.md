PA4 Reflection

1. What information connects a browser request to a PHP session?
the browser sends a cookie that contains the session ID. This cookie is called 'PA4SESSID'. when php runs the session start, it uses the ID from the cookie to load trhe session data on the server. This was a second tab can tell who is signed in without a need to ask for a password again.
2. Why use Password_verify()?
The accounts in users.json have one way password hashes. Because of this there is no original password to decrypt from a hash. PHP uses password_verify to chec whether the submitted password matches the stored hash, the app only needs a yes or no answer. 
3. why is hiding the status button insufficient?
An agent could send a POST request directly to update-status.php withing having to use the form. Even if the request says role-manager, the handler checks the role in the session. For an agent it returns 403 before changing the ticket. 
4. Why get the creators identity from the session?
The customers information belongs on the form but the server already knows which staff member signed in. Someone could edit a hidden field to make it look like another employee created the ticket. The setting created_by connects to the ID from the session to keep the record tied to the signed in account.
5. What did the session counter or flash message exercise reveal about requests that was not obvious before?
The counter reached 3 after 2 refreshes. A second tab continued at 4 although a private tab started at one. The interesting part was that the counter and success message both use the same session. A redirect starts another request, but the message disapears on refresh because getflash() explicitly removes it after its been read. 