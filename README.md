# Food App Final project

Food Review application connecting users with restaurants.

## How to run the project:

```sh
cd ./food-app
php -S 0.0.0.0:8000
```
## Folders
|Folder|What it does| 
|---|---|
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

## Use Case Peer Review Test Document
`https://uofutah-my.sharepoint.com/:w:/g/personal/u1664246_umail_utah_edu/IQBuFc3MrM-tSKYeJntgwA7TASiWauPEQDlvhBouzfdfCNQ?e=q38Xxc`

An empty one was provided with the submission.

## Two Interactive (multiple Database) Use Case Document

`https://drive.google.com/file/d/1NhoU74AJDJmz8WwuUwzj6BHtCI6bb8nK/view?usp=sharing`

## Google Docs Link
Entire Drive: `https://drive.google.com/drive/folders/1pFBwar69LHo_v8sszc-H0e5Fm21sCzCR?usp=drive_link`

All Use Case: `https://drive.google.com/drive/folders/1rNUhpPnumeZadFRbGVXBjrDwNZBb45Av?usp=drive_link`
Use Case Table: `https://docs.google.com/document/d/1XCIuM4yxrmNLhLyRXcufjjWRqNSFDrDE/edit?usp=drive_link&ouid=107667655374546497113&rtpof=true&sd=true`
Sample Wireframe: `https://drive.google.com/file/d/1w4yitsssFgfAGwqemQW9maEyOZdewe3e/view?usp=drive_link`
Sample ERD: `https://drive.google.com/file/d/1MyYr6TzavLfj0j_S0M3TxoPVp8NVQGeX/view?usp=sharing`
`
## Login, password, and roles
| Username | Password | Role |
| --- | --- | --- |
| bsmith | `mysecret` | Admin, able to interact with everything, though on unique pages |
| pjones | `acrobat` | user, able to interact as a normal user, no admin access |
| All other users in initial seed | `acrobat` | Various users. 16-20 are seed business owners |
| bmann | `acrobat` | Restaurant owner, but basic user |

## Pages and explainations

| Area | Average Starting Point | Who | What you can do | Data |
|--|--|--|--|--|
| Home | home.php | Everyone | View restaurant and food info | RESTAURANT AND FOOD DB |
| Login | login.php | Everyone | Login information | USER DB |
| Restaurant page | restaurant/restaurant-detail.php | Everyone | Current Restaurant with Food Items | RESTAURANT, FOOD |
| Food | food/food-detail.php | Everyone |  View Food and with proper access, edit/delete food items | FOOD, REVIEW |
| Review | review/review-view.php | Everyone | See review, edit and delete if proper access | REVIEW |
| Member | member/member-view.php or myaccount.php | Everyone | See member info, change if proper access | MEMBER |
| User | user/user-view.php | Admin | See user info and manage | USER |
| Admin | admin-page.php | Admin | Admin portal to interact with main objects | USER, MEMBER, RESTAURANT, FOOD, REVIEW, SUBSCRIPTION |


## Team Contribution

Brayden Riding - Various CRUDS, CSS, debugging.

Puuvai Duarte - Final Documentation and Use Case Docs.

Benjamin Hinchman - includes, database, admin page and Various CRUDS, debugging.


## AI Use Disclosure

AI was used in the development and testing of some of the code base, as well as some use case documents. Group takes full responsibility for the output of all AI prompts and suggestions.

## Ethical Considerations

Some of the ethcial considerations were based around access and ease of use. Allowing all users to have access to everything any user could would simplify development but be insecure. As was stated in the presentation video, following the principle of 'least privilege' is a good idea in any situation, especially so of admins. Making sure that Admins have access to everything, but not easy access to everything, is an obfuscation step that is helpful, if not annoying on the side of an administrator, but protecting the integrity of data as part of the CIA cybersecurity triad is essential. We approached this by making sure that every route that wasn't creating an account or the home page was protected, and where it could cause some problems for some user, it helps to make sure that only logged-in users can meaningfully interact with the website. 

Further ethical considerations can be found here: `https://docs.google.com/document/d/1sx_wcfRe9qCg4jpAcfcgNtxrubSCCRON/edit`
