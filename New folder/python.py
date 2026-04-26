from collections import deque

graph = {
    'A': ['B', 'D'],
    'B': ['A', 'C', 'E'],
    'C': ['B'],
    'D': ['A', 'E'],
    'E': ['B', 'D']
}


#BFS
def BFS(node,goal):
    queue=deque([(node,[node])])
    explored =set()
    while queue: 
        u,path=queue.popleft()
        if u==goal:
            return path
        explored.add(u)
        for neig in graph[u]:
            if neig not in explored and neig not in(q[0] for q in queue):
                queue.append((neig,path+[neig]))
    return None

print(BFS('A','C'))


#DFS (iterative)
def DFS(start,goal):
    stk=[(start,[start])]
    explored=set()
    while stk:
        u,path=stk.pop()
        if u==goal:
            return path
        explored.add(u)
        for neig in graph[u]:
            if neig not in explored and neig not in (s[0] for s in stk):
                stk.append((neig,path+[neig]))
print(DFS('A','C'))


#machine learning
import pandas as pd
import numpy as np
from sklearn.linear_model import LinearRegression,LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score,confusion_matrix
from sklearn.naive_bayes import MultinomialNB
#split data
df=pd.read_csv('file.csv')
X=df[['feature1','feature2']]
y=df['target']
x_train,x_test,y_train,y_test=train_test_split(X,y,test_size=0.2,random_state=42)

#linear regression
reg_linear=LinearRegression()
reg_linear.fit(x_train,y_train)
y_pred_linear=reg_linear.predict(x_test)

#logisitc regression
reg_logistic=LogisticRegression()
reg_logistic.fit(x_train,y_train)
y_pred_logistic=reg_logistic.predict(x_test)

#naive bayes
nb_model=MultinomialNB()
nb_model.fit(x_train,y_train)
y_pred_naive_bayes=nb_model.predict(x_test)

#evaluation metrics

#confusion matrix
cm=confusion_matrix(y_test,y_pred_logistic)


#accuracy
accuracy = accuracy_score(y_test, y_pred_logistic)



print(accuracy)