CREATE TABLE IF NOT EXISTS b_saray_loymax_user (
  USER_ID INT NOT NULL,
  LOYMAX_PHONE varchar(15) NOT NULL,
  LOYMAX_PERSON_ID INT NOT NULL,
  PRIMARY KEY (USER_ID)
);
CREATE UNIQUE INDEX ix_b_saray_loymax_user__phone ON b_saray_loymax_user (PHONE);

CREATE TABLE IF NOT EXISTS b_saray_loymax_purchase (
  ORDER_ID INT NOT NULL,
  PREFIX varchar(10) NOT NULL,
  CHEQUE_DATE varchar(30) NOT NULL,
  PRIMARY KEY (ORDER_ID)
);
