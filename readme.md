### Assessment by Jelmer
This code is an assement made by Jelmer Brantjes. The project will be a work in progress (WIP). So there might be unforseen consequences

---

1. run ``composer install``
2. run ``npm install``
3. start xampp/wampp for the database connection
4. run ``symfony server:start``
> You might need to add a port parameter if xampp/wampp claims the 8000 port do this using ``--port=8001`` parameter
5. run ``symfony console doctrine:migrations:migrate``
6. run ``npm run dev`` or ``npm run watch``

---

##### Additional information

The application does not use any authentication or much security like 