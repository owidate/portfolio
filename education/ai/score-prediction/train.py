import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LinearRegression

df = pd.read_csv("students.csv")
X_train, X_test, y_train, y_test = train_test_split(
    df[['hours', 'attendance']], df["score"], test_size=0.25, random_state=42)
model = LinearRegression()
model.fit(X_train, y_train)
print("R^2 on test data:", round(model.score(X_test, y_test), 3))
