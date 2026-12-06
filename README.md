# Food App Final project

Food Review application connecting users with restaurants.

## How to run the project:

```sh
cd ./food-app
php -S 0.0.0.0:8000
```
## Folders

| `css/` | CSS file |
| `follow` | handles the 'follow' logic |
| `food/` | handles the 'food' logic and webpages CRUD |
| `images/` | Includes the one image |
| `includes/` | Authentication/Authorization, header, nav, footer, validation |
| `member/` | Member(customer) CRUD and webpages |
| `restaurant/` | Restaurant CRUD |
| `review/` | review CRUD webpages |
| `subscription/` | Subscription logic |
| `user` | User CRUD webpages and logic |
| `/` | Admin page, login/logout, home, and authentication for login |

## Login, password, and roles
| bsmith | `mysecret` | Admin, able to interact with everything, though on unique pages |
| pjones | `acrobat` | user, able to interact as a normal user, no admin access |
| All other users in initial seed | `acrobat` | Various users. 16-20 are seed business owners |
| bmann | `acrobat` | Restaurant owner, but basic user |

## Team Contribution

Brayden Riding - Various CRUDS, CSS, debugging
Puuvai Duarte - Final Documentation and Use Case Docs
Benjamin Hinchman - includes, database, admin page and Various CRUDS, debugging

