CREATE TABLE IF NOT EXISTS b_saray_loymax_user
(
	USER_ID int not null,
	LOYMAX_PHONE varchar(15) NOT NULL,
	LOYMAX_PERSON_ID int not null,
	PRIMARY KEY (USER_ID)
);

CREATE TABLE IF NOT EXISTS b_saray_loymax_purchase
(
	ORDER_ID int not null,
	PREFIX varchar(10) NOT NULL,
	CHEQUE_DATE varchar(30) NOT NULL,
	PRIMARY KEY (ORDER_ID)
);
