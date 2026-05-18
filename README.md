## About this project

Just a small project with some features. Imitates websites like Se7en.ru to a certain extent.
Admin can create categories and posts, editors can create posts and readers can leave comments to these posts. Role-based access is hardcoded it's not flexible

New users can be created using 
``` bash
php artisan users:create
```

Registration is not implemented.

API documentation is available on <your-ip>/doc/

Some feature tests are also implemented, you can run them using
``` bash
php artisan test
```
One of the tests fails sometimes because post slugs have to be unique. I might add a library later to solve that issue

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
