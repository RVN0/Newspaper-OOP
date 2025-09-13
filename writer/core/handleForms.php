<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../../index.php");
}

if (isset($_POST['insertArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	
	// Handle image upload
	$image_path = null;
	if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] === UPLOAD_ERR_OK) {
		$image_path = $articleObj->uploadImage($_FILES['article_image']);
		if ($image_path === false) {
			$_SESSION['message'] = "Image upload failed. Please check file type and size.";
			$_SESSION['status'] = '400';
			header("Location: ../index.php");
			exit();
		}
	}
	
	if ($articleObj->createArticle($title, $description, $author_id, $image_path)) {
		header("Location: ../index.php");
	}
}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	if ($articleObj->updateArticle($article_id, $title, $description)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	echo $articleObj->deleteArticle($article_id);
}

// Notification handling
if (isset($_POST['markNotificationRead'])) {
	$notification_id = $_POST['notification_id'];
	echo $notificationObj->markAsRead($notification_id);
}

if (isset($_POST['deleteNotification'])) {
	$notification_id = $_POST['notification_id'];
	echo $notificationObj->deleteNotification($notification_id);
}

if (isset($_POST['markAllNotificationsRead'])) {
	echo $notificationObj->markAllAsRead($_SESSION['user_id']);
}

// Edit request handling
if (isset($_POST['requestEditAccess'])) {
	$article_id = $_POST['article_id'];
	$author_id = $_POST['author_id'];
	$requester_id = $_SESSION['user_id'];
	$message = isset($_POST['message']) ? trim($_POST['message']) : null;
	
	// Check if user has already requested edit access
	if (!$editRequestObj->hasRequestedEditAccess($article_id, $requester_id)) {
		// Create the edit request
		if ($editRequestObj->createEditRequest($article_id, $requester_id, $author_id, $message)) {
			// Get article details for notification
			$article = $articleObj->getArticleById($article_id);
			$requester = $userObj->getUserById($requester_id);
			
			// Create notification for the author
			$notificationMessage = "User '{$requester['username']}' has requested edit access to your article '{$article['title']}'.";
			if ($message) {
				$notificationMessage .= " Message: " . $message;
			}
			
			$notificationObj->createNotification($author_id, $notificationMessage, 'info');
			echo 'success';
		} else {
			echo 'Failed to create edit request';
		}
	} else {
		echo 'You have already requested edit access to this article';
	}
}

// Handle editing shared articles
if (isset($_POST['editSharedArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	$user_id = $_SESSION['user_id'];
	
	// Check if user has edit access to this article
	if ($editRequestObj->hasEditAccess($article_id, $user_id)) {
		if ($articleObj->updateArticle($article_id, $title, $description)) {
			header("Location: ../shared_articles.php");
		} else {
			header("Location: ../shared_articles.php?error=update_failed");
		}
	} else {
		header("Location: ../shared_articles.php?error=no_access");
	}
}

// Handle accept/reject edit requests
if (isset($_POST['action']) && isset($_POST['request_id'])) {
	$request_id = $_POST['request_id'];
	$action = $_POST['action'];
	$user_id = $_SESSION['user_id'];
	
	// Get the request details
	$request = $editRequestObj->getEditRequestById($request_id);
	
	if ($request && $request['author_id'] == $user_id) {
		if ($action === 'accept_request') {
			// Update request status to accepted
			if ($editRequestObj->updateRequestStatus($request_id, 'accepted')) {
				// Create notification for the requester
				$notificationMessage = "Your edit request for article '{$request['article_title']}' has been accepted! You now have edit access to this article.";
				$notificationObj->createNotification($request['requester_id'], $notificationMessage, 'success');
				echo 'success';
			} else {
				echo 'Failed to accept request';
			}
		} elseif ($action === 'reject_request') {
			// Update request status to rejected
			if ($editRequestObj->updateRequestStatus($request_id, 'rejected')) {
				// Create notification for the requester
				$notificationMessage = "Your edit request for article '{$request['article_title']}' has been rejected.";
				$notificationObj->createNotification($request['requester_id'], $notificationMessage, 'warning');
				echo 'success';
			} else {
				echo 'Failed to reject request';
			}
		}
	} else {
		echo 'Unauthorized action';
	}
}