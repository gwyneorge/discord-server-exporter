# What is this
Used to be a monolith to host personal services.
Its only function now is the discord export api.
Run it with laravel and export a discord server on a database.

run the migrations 
```
php artisan migrate
```
laravel will automatically skip existing tables so you can use existing users.
And call the endpoint with the bearer token you receive on login.
Or change the route idc i am not your mom. I am talking to my self here.
More bellow the endpoints

# Endpoints

| Method | Endpoint                  | required params |
| ------ | ------------------------- | --------------- |
| POST   | api/discord/server-export | serverId        | 
| GET    | api/discord/channels      |                 |
| GET    | api/discord/messages      |                 |

`api/discord/server-export` Starts a job and handles the export of a discord server. It saves the images in memory. Its saves the channels + the categories. And each message. It also saves the raw un-parsed response for everything

`channels` + `messages` just return the exported messages to feel something..

> basically use the `api/discord/server-export` to export a discord server
>  Channels, messages
>  You need to configure your DISCORD_TOKEN in .env
>  Get it from an http call's headers in the network tab by opening discord on the web.
>  That's how you will get the serverId for the params
>  Added mongo support for raw messages. 
>    To use it you need to configure the two `env variables` and install `composer install --ignore-platform-req=ext-mongodb`

# Faq (yes i am talking to my self)

- How much has this been limit testest? almost none. I have only used it to export a personal server which i have owner permissions. I don't know its limits. I Just call the http calls discord uses for its messages.

- Does it save the images? Yes it saves the images in Laravel's storage directory

- Does it have a pull service to know when the job is finished? no implement it. Or spam the queues.

- Does it have fail catches? yes.

- I do not remember what datatype serverId needed to be.

- There is no catch for critical failure on the jobs like laravel fuse so careful. (or just `migrate:fresh` every time the internet falls lolololol)
