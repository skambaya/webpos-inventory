<?php
echo "
	/* Style the menu */
	.menu {
		display: flex;
		flex-direction: column;
		background-color: #f9f9f9;
		padding: 10px;
		width:20%;
	}
	#main {
		background-color: #000000;
		padding: 10px;
		width:30%;
		float: left;
		margin-top: 0;
	}
#navigation {
	float: left;
	display: flex;
		flex-direction: column;
		background-color: #f9f9f9;
		padding: 10px;
		width:20%;
}
input[type=logout] {
      background-color:red;
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 2px;
      cursor: pointer;
      height: 5%;
      width: 40%;
    }
    input[type=logout]:hover {
      background-color:indianred;
    }
	input[type=button] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 5px;
      margin-top: 2px;
      border-radius: 5px;
      cursor: pointer;
      border-style: solid;
      height: 2%;
      width: 42%;
      text-align: left;
    }
    input[type=button]:hover {
      background-color: #45a049;
    }

	/* Style the menu items */
	.menu a {
		color: #333;
		padding: 10px;
		text-decoration: none;
		font-weight: bold;
		width: 20%;
	}

	/* Add a hover effect to the menu items */
	.menu a:hover {
		background-color: #ddd;
		width: 20%;
	}

	/* Style the menu button */
	.menu-btn {
		display: none;
	}

	/* Media query for small screens */
	@media screen and (max-width: 600px) {
		.menu {
			position: absolute;
			top: 50px;
			left: 0;
			width: 100%;
			display: none;
			background-color: #333;
			color: #fff;
			padding: 10px;
		}

		.menu a {
			color: #fff;
			width: 20%;
		}

		.menu-btn {
			display: block;
			position: fixed;
			top: 0;
			right: 0;
			padding: 10px;
			background-color: #333;
			color: #fff;
			border: none;
			cursor: pointer;
			width: 20%;
		}

		.menu-btn:hover {
			background-color: #555;
			width: 20%;
		}

		.menu-show {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			height: 100vh;
			background-color: rgba(0, 0, 0, 0.5);
			z-index: 1;
			width: 20%;
		}

		.menu-show .menu {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			width: 80%;
			margin: 0 auto;
		}

		.menu-show .menu a {
			padding: 20px;
			font-size: 20px;
			text-align: center;
			border-bottom: 1px solid #fff;
			width: 100%;
		}
	}
";
 ?>