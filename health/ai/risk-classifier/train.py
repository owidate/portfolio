import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler

df = pd.read_csv("patients.csv")
X_train, X_test, y_train, y_test = train_test_split(
    df[['age', 'bmi', 'glucose']], df["high_risk"], test_size=0.25, random_state=42)
model = make_pipeline(StandardScaler(), LogisticRegression())
model.fit(X_train, y_train)
print("Accuracy on test data:", round(model.score(X_test, y_test), 3))
