# What is nexus?

- Nexus started as the 50th attempt to make a blog.
- Then became the back end for the 100th attempt to make a blog.
- And now it has became the home for personal services.

To use clone the project and configure your database in .env
Run the migrations.
# Services

| Method | Endpoint                  | required params |
| ------ | ------------------------- | --------------- |
| POST   | api/discord/server-export | serverId        |
| GET    | api/discord/channels      |                 |
| GET    | api/discord/messages      |                 |


> basically use the `api/discord/server-export` to export a discord server
>  Channels, messages
>  You need to configure your DISCORD_TOKEN in .env
>  Get it from an http call's headers in the network tab by opening discord on the web.
>  That's how you will get the serverId for the params

# Faq (yes i am talking to my self)

- How much has this been limit testest? almost none. I have only used it to export a personal server which i have owner permissions. I don't know its limits. I Just call the http calls discord uses for its messages.

- Does it save the images? Yes it saves the images in Laravel's storage directory

- Does it have a pull service to know when the job que is finished? no implement it. Wait till its implement it. Or spam the db lol.

- Does it have fail catches. yes
